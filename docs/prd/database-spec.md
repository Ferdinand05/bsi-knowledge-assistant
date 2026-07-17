# Database Structure — BSI Knowledge Assistant

## 1. Informasi Umum

BSI Knowledge Assistant menggunakan:

- Database: PostgreSQL
- ORM: Laravel Eloquent
- Vector Search: PostgreSQL + pgvector
- AI Conversation: Laravel AI SDK
- Object Storage: Cloudflare R2

Dokumen ini hanya membahas:

- struktur tabel;
- kolom;
- tipe data;
- foreign key;
- index;
- unique constraint;
- relasi antar tabel;
- urutan migration.

Dokumen ini tidak membahas:

- halaman frontend;
- Filament Resource;
- proses upload file;
- proses RAG;
- embedding generation;
- queue;
- chatbot interface;
- autentikasi UI.

---

# 2. Ringkasan Tabel

## Authentication

```text
roles
users
password_reset_tokens
sessions
```

## Laravel AI SDK

Gunakan tabel bawaan Laravel AI SDK yang sudah tersedia di project.

Secara konseptual:

```text
agent_conversations
agent_conversation_messages
```

Nama tabel dan tipe primary key harus mengikuti migration asli Laravel AI SDK.

## Knowledge Management

```text
knowledge_categories
knowledge_sources
knowledge_documents
document_chunks
faqs
```

## Chat Monitoring

```text
message_sources
message_feedback
unanswered_questions
```

---

# 3. Struktur Relasi Utama

```text
roles
└── users

knowledge_categories
├── knowledge_sources
│   └── knowledge_documents
│       └── document_chunks
│           └── message_sources
└── faqs

users
├── knowledge_documents
├── faqs
├── message_feedback
└── unanswered_questions

agent_conversations
└── agent_conversation_messages
    ├── message_sources
    ├── message_feedback
    └── unanswered_questions
```

---

# 4. Tabel `roles`

Tabel `roles` menyimpan hak akses pengguna.

```text
roles
-----
id
name
slug
description
is_active
created_at
updated_at
```

## Struktur Kolom

| Kolom         | Tipe         | Ketentuan         |
| ------------- | ------------ | ----------------- |
| `id`          | bigint       | Primary key       |
| `name`        | varchar(100) | Wajib             |
| `slug`        | varchar(50)  | Wajib dan unique  |
| `description` | text         | Nullable          |
| `is_active`   | boolean      | Default `true`    |
| `created_at`  | timestamp    | Laravel timestamp |
| `updated_at`  | timestamp    | Laravel timestamp |

## Data Awal

```text
Administrator
slug: admin

User
slug: user
```

## Constraint

```text
unique(slug)
index(is_active)
```

## Relasi

```text
roles hasMany users
```

## Aturan Penghapusan

Role tidak menggunakan soft delete.

Role yang sudah digunakan oleh user tidak boleh dihapus.

Foreign key user menggunakan:

```text
restrict on delete
```

---

# 5. Tabel `users`

Gunakan tabel `users` bawaan Laravel dan tambahkan kolom yang diperlukan.

```text
users
-----
id
role_id
name
email
email_verified_at
password
user_type
status
last_login_at
remember_token
created_at
updated_at
deleted_at
```

## Struktur Kolom

| Kolom               | Tipe         | Ketentuan              |
| ------------------- | ------------ | ---------------------- |
| `id`                | bigint       | Primary key            |
| `role_id`           | bigint       | Foreign key ke `roles` |
| `name`              | varchar(255) | Wajib                  |
| `email`             | varchar(255) | Wajib dan unique       |
| `email_verified_at` | timestamp    | Nullable               |
| `password`          | varchar(255) | Wajib                  |
| `user_type`         | varchar(30)  | Nullable untuk admin   |
| `status`            | varchar(20)  | Default `active`       |
| `last_login_at`     | timestamp    | Nullable               |
| `remember_token`    | varchar(100) | Nullable               |
| `created_at`        | timestamp    | Laravel timestamp      |
| `updated_at`        | timestamp    | Laravel timestamp      |
| `deleted_at`        | timestamp    | Soft delete            |

## Nilai `user_type`

```text
student
alumni
other
```

Label aplikasi:

```text
student = Mahasiswa
alumni = Alumni
other = Lainnya
```

## Nilai `status`

```text
active
inactive
```

## Aturan Bisnis

Untuk role admin:

```text
role.slug = admin
user_type boleh null
```

Untuk role user:

```text
role.slug = user
user_type wajib:
- student
- alumni
- other
```

Registrasi publik selalu menghasilkan:

```text
role = user
status = active
```

## Constraint

```text
unique(email)
index(role_id)
index(user_type)
index(status)
index(last_login_at)
```

## Foreign Key

```text
role_id
references roles.id
restrict on delete
cascade on update
```

## Relasi

```text
users belongsTo roles
users hasMany knowledge_documents melalui uploaded_by
users hasMany faqs melalui created_by
users hasMany message_feedback
users hasMany unanswered_questions
users hasMany unanswered_questions melalui assigned_to
```

---

# 6. Tabel `password_reset_tokens`

Gunakan struktur bawaan Laravel.

```text
password_reset_tokens
---------------------
email
token
created_at
```

## Struktur Kolom

| Kolom        | Tipe         | Ketentuan            |
| ------------ | ------------ | -------------------- |
| `email`      | varchar(255) | Primary atau indexed |
| `token`      | varchar(255) | Wajib                |
| `created_at` | timestamp    | Nullable             |

Tidak memerlukan model khusus.

---

# 7. Tabel `sessions`

Gunakan tabel session bawaan Laravel jika session driver menggunakan database.

```text
sessions
--------
id
user_id
ip_address
user_agent
payload
last_activity
```

## Struktur Kolom

| Kolom           | Tipe         | Ketentuan         |
| --------------- | ------------ | ----------------- |
| `id`            | varchar(255) | Primary key       |
| `user_id`       | bigint       | Nullable          |
| `ip_address`    | varchar(45)  | Nullable          |
| `user_agent`    | text         | Nullable          |
| `payload`       | longtext     | Wajib             |
| `last_activity` | integer      | Wajib dan indexed |

## Index

```text
index(user_id)
index(last_activity)
```

---

# 8. Tabel Percakapan Laravel AI SDK

Gunakan tabel bawaan Laravel AI SDK.

Jangan membuat ulang tabel percakapan atau pesan apabila sudah tersedia.

Secara konseptual:

```text
agent_conversations
-------------------
id
user_id atau user polymorphic
title
created_at
updated_at
```

```text
agent_conversation_messages
---------------------------
id
conversation_id
role
content
metadata
created_at
updated_at
```

Struktur final harus mengikuti migration Laravel AI SDK yang terdapat di project.

Sebelum membuat tabel yang mereferensikan message, periksa:

- nama tabel message;
- nama primary key;
- tipe primary key;
- apakah menggunakan bigint;
- apakah menggunakan UUID;
- apakah menggunakan ULID;
- apakah menggunakan relasi polymorphic.

---

# 9. Tabel `knowledge_categories`

Tabel `knowledge_categories` digunakan untuk mengelompokkan knowledge base.

```text
knowledge_categories
--------------------
id
name
slug
description
icon
sort_order
is_active
created_at
updated_at
deleted_at
```

## Struktur Kolom

| Kolom         | Tipe             | Ketentuan         |
| ------------- | ---------------- | ----------------- |
| `id`          | bigint           | Primary key       |
| `name`        | varchar(150)     | Wajib             |
| `slug`        | varchar(160)     | Wajib dan unique  |
| `description` | text             | Nullable          |
| `icon`        | varchar(100)     | Nullable          |
| `sort_order`  | integer unsigned | Default `0`       |
| `is_active`   | boolean          | Default `true`    |
| `created_at`  | timestamp        | Laravel timestamp |
| `updated_at`  | timestamp        | Laravel timestamp |
| `deleted_at`  | timestamp        | Soft delete       |

## Contoh Data

```text
Pendaftaran
Akademik
Outline
Skripsi
Seminar
Sidang
Kelulusan
Wisuda
Alumni
Informasi Umum
```

## Constraint

```text
unique(slug)
index(is_active)
index(sort_order)
```

## Relasi

```text
knowledge_categories hasMany knowledge_sources
knowledge_categories hasMany faqs
```

---

# 10. Tabel `knowledge_sources`

Tabel `knowledge_sources` menyimpan asal informasi.

```text
knowledge_sources
-----------------
id
knowledge_category_id
name
slug
source_type
description
official_url
is_official
is_active
created_at
updated_at
deleted_at
```

## Struktur Kolom

| Kolom                   | Tipe         | Ketentuan         |
| ----------------------- | ------------ | ----------------- |
| `id`                    | bigint       | Primary key       |
| `knowledge_category_id` | bigint       | Foreign key       |
| `name`                  | varchar(255) | Wajib             |
| `slug`                  | varchar(255) | Wajib dan unique  |
| `source_type`           | varchar(30)  | Wajib             |
| `description`           | text         | Nullable          |
| `official_url`          | text         | Nullable          |
| `is_official`           | boolean      | Default `false`   |
| `is_active`             | boolean      | Default `true`    |
| `created_at`            | timestamp    | Laravel timestamp |
| `updated_at`            | timestamp    | Laravel timestamp |
| `deleted_at`            | timestamp    | Soft delete       |

## Nilai `source_type`

```text
document
website
manual
regulation
announcement
faq
```

## Constraint

```text
unique(slug)
index(knowledge_category_id)
index(source_type)
index(is_official)
index(is_active)
```

## Foreign Key

```text
knowledge_category_id
references knowledge_categories.id
restrict on delete
cascade on update
```

## Relasi

```text
knowledge_sources belongsTo knowledge_categories
knowledge_sources hasMany knowledge_documents
```

---

# 11. Tabel `knowledge_documents`

Tabel `knowledge_documents` menyimpan metadata dokumen.

File asli disimpan di Cloudflare R2.

```text
knowledge_documents
-------------------
id
knowledge_source_id
uploaded_by
title
slug
description
disk
bucket
object_key
original_filename
mime_type
file_size
checksum
version
effective_at
expires_at
status
processing_error
processed_at
is_active
metadata
created_at
updated_at
deleted_at
```

## Struktur Kolom

| Kolom                 | Tipe            | Ketentuan                      |
| --------------------- | --------------- | ------------------------------ |
| `id`                  | bigint          | Primary key                    |
| `knowledge_source_id` | bigint          | Foreign key                    |
| `uploaded_by`         | bigint          | Foreign key ke users, nullable |
| `title`               | varchar(255)    | Wajib                          |
| `slug`                | varchar(255)    | Wajib                          |
| `description`         | text            | Nullable                       |
| `disk`                | varchar(50)     | Default `r2`                   |
| `bucket`              | varchar(100)    | Nullable                       |
| `object_key`          | text            | Wajib                          |
| `original_filename`   | varchar(255)    | Wajib                          |
| `mime_type`           | varchar(100)    | Wajib                          |
| `file_size`           | bigint unsigned | Wajib                          |
| `checksum`            | varchar(64)     | Wajib                          |
| `version`             | varchar(50)     | Nullable                       |
| `effective_at`        | date            | Nullable                       |
| `expires_at`          | date            | Nullable                       |
| `status`              | varchar(30)     | Default `draft`                |
| `processing_error`    | text            | Nullable                       |
| `processed_at`        | timestamp       | Nullable                       |
| `is_active`           | boolean         | Default `true`                 |
| `metadata`            | jsonb           | Nullable                       |
| `created_at`          | timestamp       | Laravel timestamp              |
| `updated_at`          | timestamp       | Laravel timestamp              |
| `deleted_at`          | timestamp       | Soft delete                    |

## Nilai `status`

```text
draft
pending
processing
completed
failed
archived
```

## Constraint

```text
unique(object_key)
unique(knowledge_source_id, slug)

index(knowledge_source_id)
index(uploaded_by)
index(status)
index(is_active)
index(effective_at)
index(expires_at)
index(checksum)
```

## Foreign Key Sumber

```text
knowledge_source_id
references knowledge_sources.id
restrict on delete
cascade on update
```

## Foreign Key Uploader

```text
uploaded_by
references users.id
null on delete
cascade on update
```

## Relasi

```text
knowledge_documents belongsTo knowledge_sources
knowledge_documents belongsTo users sebagai uploader
knowledge_documents hasMany document_chunks
```

---

# 12. Tabel `document_chunks`

Tabel `document_chunks` menyimpan potongan teks dokumen.

```text
document_chunks
---------------
id
knowledge_document_id
chunk_index
content
content_hash
token_count
page_number
section_title
heading
embedding
embedding_provider
embedding_model
metadata
created_at
updated_at
```

## Struktur Kolom

| Kolom                   | Tipe             | Ketentuan         |
| ----------------------- | ---------------- | ----------------- |
| `id`                    | bigint           | Primary key       |
| `knowledge_document_id` | bigint           | Foreign key       |
| `chunk_index`           | integer unsigned | Wajib             |
| `content`               | text             | Wajib             |
| `content_hash`          | varchar(64)      | Wajib             |
| `token_count`           | integer unsigned | Nullable          |
| `page_number`           | integer unsigned | Nullable          |
| `section_title`         | varchar(255)     | Nullable          |
| `heading`               | varchar(255)     | Nullable          |
| `embedding`             | vector           | Nullable          |
| `embedding_provider`    | varchar(50)      | Nullable          |
| `embedding_model`       | varchar(150)     | Nullable          |
| `metadata`              | jsonb            | Nullable          |
| `created_at`            | timestamp        | Laravel timestamp |
| `updated_at`            | timestamp        | Laravel timestamp |

## Constraint

```text
unique(knowledge_document_id, chunk_index)
index(knowledge_document_id)
index(content_hash)
index(page_number)
```

## Foreign Key

```text
knowledge_document_id
references knowledge_documents.id
cascade on delete
cascade on update
```

## Relasi

```text
document_chunks belongsTo knowledge_documents
document_chunks hasMany message_sources
```

## Ketentuan Embedding

Dimensi vector harus mengikuti model embedding yang digunakan.

Contoh:

```text
vector(768)
vector(1024)
vector(1536)
```

Dimensi embedding tidak boleh ditebak.

Jika model embedding belum dipilih, buat migration terpisah:

```text
create_document_chunks_table
add_embedding_to_document_chunks_table
```

Kolom embedding ditambahkan setelah provider, model, dan dimensinya sudah ditentukan.

---

# 13. Tabel `faqs`

Tabel `faqs` menyimpan pertanyaan dan jawaban manual.

```text
faqs
----
id
knowledge_category_id
created_by
question
answer
keywords
source_url
priority
is_active
published_at
created_at
updated_at
deleted_at
```

## Struktur Kolom

| Kolom                   | Tipe      | Ketentuan                      |
| ----------------------- | --------- | ------------------------------ |
| `id`                    | bigint    | Primary key                    |
| `knowledge_category_id` | bigint    | Foreign key                    |
| `created_by`            | bigint    | Foreign key ke users, nullable |
| `question`              | text      | Wajib                          |
| `answer`                | text      | Wajib                          |
| `keywords`              | jsonb     | Nullable                       |
| `source_url`            | text      | Nullable                       |
| `priority`              | integer   | Default `0`                    |
| `is_active`             | boolean   | Default `true`                 |
| `published_at`          | timestamp | Nullable                       |
| `created_at`            | timestamp | Laravel timestamp              |
| `updated_at`            | timestamp | Laravel timestamp              |
| `deleted_at`            | timestamp | Soft delete                    |

## Constraint

```text
index(knowledge_category_id)
index(created_by)
index(is_active)
index(priority)
index(published_at)
```

## Foreign Key Kategori

```text
knowledge_category_id
references knowledge_categories.id
restrict on delete
cascade on update
```

## Foreign Key Creator

```text
created_by
references users.id
null on delete
cascade on update
```

## Relasi

```text
faqs belongsTo knowledge_categories
faqs belongsTo users sebagai creator
```

---

# 14. Tabel `message_sources`

Tabel `message_sources` menyimpan sumber yang digunakan oleh jawaban AI.

```text
message_sources
---------------
id
agent_conversation_message_id
document_chunk_id
retrieval_rank
similarity_score
rerank_score
excerpt
metadata
created_at
updated_at
```

## Struktur Kolom

| Kolom                           | Tipe                     | Ketentuan         |
| ------------------------------- | ------------------------ | ----------------- |
| `id`                            | bigint                   | Primary key       |
| `agent_conversation_message_id` | mengikuti Laravel AI SDK | Wajib             |
| `document_chunk_id`             | bigint                   | Foreign key       |
| `retrieval_rank`                | integer unsigned         | Wajib             |
| `similarity_score`              | decimal(10,8)            | Nullable          |
| `rerank_score`                  | decimal(10,8)            | Nullable          |
| `excerpt`                       | text                     | Nullable          |
| `metadata`                      | jsonb                    | Nullable          |
| `created_at`                    | timestamp                | Laravel timestamp |
| `updated_at`                    | timestamp                | Laravel timestamp |

## Constraint

```text
unique(agent_conversation_message_id, document_chunk_id)

index(agent_conversation_message_id)
index(document_chunk_id)
index(retrieval_rank)
```

## Foreign Key Chunk

```text
document_chunk_id
references document_chunks.id
restrict on delete
cascade on update
```

## Foreign Key Message

Foreign key harus mengikuti struktur tabel message dari Laravel AI SDK.

Gunakan salah satu sesuai tipe ID:

```text
foreignId
foreignUuid
foreignUlid
```

Jangan mengasumsikan bahwa primary key message selalu bigint.

## Relasi

```text
message_sources belongsTo document_chunks
message_sources belongsTo agent_conversation_messages
```

---

# 15. Tabel `message_feedback`

Tabel `message_feedback` menyimpan penilaian user terhadap jawaban AI.

```text
message_feedback
----------------
id
agent_conversation_message_id
user_id
rating
reason
comment
created_at
updated_at
```

## Struktur Kolom

| Kolom                           | Tipe                     | Ketentuan         |
| ------------------------------- | ------------------------ | ----------------- |
| `id`                            | bigint                   | Primary key       |
| `agent_conversation_message_id` | mengikuti Laravel AI SDK | Wajib             |
| `user_id`                       | bigint                   | Foreign key       |
| `rating`                        | varchar(20)              | Wajib             |
| `reason`                        | varchar(50)              | Nullable          |
| `comment`                       | text                     | Nullable          |
| `created_at`                    | timestamp                | Laravel timestamp |
| `updated_at`                    | timestamp                | Laravel timestamp |

## Nilai `rating`

```text
helpful
not_helpful
```

## Nilai `reason`

```text
incorrect
outdated
unclear
incomplete
irrelevant
source_not_found
other
```

## Constraint

```text
unique(user_id, agent_conversation_message_id)

index(agent_conversation_message_id)
index(user_id)
index(rating)
index(reason)
```

## Foreign Key User

```text
user_id
references users.id
cascade on delete
cascade on update
```

## Foreign Key Message

Foreign key message mengikuti struktur Laravel AI SDK.

## Relasi

```text
message_feedback belongsTo users
message_feedback belongsTo agent_conversation_messages
```

---

# 16. Tabel `unanswered_questions`

Tabel `unanswered_questions` menyimpan pertanyaan yang belum dapat dijawab.

```text
unanswered_questions
--------------------
id
agent_conversation_message_id
user_id
question
normalized_question
reason
highest_similarity_score
status
assigned_to
resolution_notes
resolved_at
created_at
updated_at
```

## Struktur Kolom

| Kolom                           | Tipe                     | Ketentuan         |
| ------------------------------- | ------------------------ | ----------------- |
| `id`                            | bigint                   | Primary key       |
| `agent_conversation_message_id` | mengikuti Laravel AI SDK | Nullable          |
| `user_id`                       | bigint                   | Nullable          |
| `question`                      | text                     | Wajib             |
| `normalized_question`           | text                     | Nullable          |
| `reason`                        | varchar(50)              | Wajib             |
| `highest_similarity_score`      | decimal(10,8)            | Nullable          |
| `status`                        | varchar(30)              | Default `pending` |
| `assigned_to`                   | bigint                   | Nullable          |
| `resolution_notes`              | text                     | Nullable          |
| `resolved_at`                   | timestamp                | Nullable          |
| `created_at`                    | timestamp                | Laravel timestamp |
| `updated_at`                    | timestamp                | Laravel timestamp |

## Nilai `reason`

```text
no_context
low_similarity
out_of_scope
ambiguous
document_expired
provider_error
blocked
```

## Nilai `status`

```text
pending
reviewing
resolved
ignored
```

## Constraint

```text
index(agent_conversation_message_id)
index(user_id)
index(reason)
index(status)
index(assigned_to)
index(created_at)
```

## Foreign Key User

```text
user_id
references users.id
null on delete
cascade on update
```

## Foreign Key Assignee

```text
assigned_to
references users.id
null on delete
cascade on update
```

## Foreign Key Message

Foreign key message mengikuti struktur Laravel AI SDK dan nullable.

## Relasi

```text
unanswered_questions belongsTo users
unanswered_questions belongsTo users sebagai assignee
unanswered_questions belongsTo agent_conversation_messages
```

---

# 17. Ringkasan Foreign Key

| Tabel                  | Kolom                           | Referensi                 | Aturan Delete |
| ---------------------- | ------------------------------- | ------------------------- | ------------- |
| `users`                | `role_id`                       | `roles.id`                | Restrict      |
| `knowledge_sources`    | `knowledge_category_id`         | `knowledge_categories.id` | Restrict      |
| `knowledge_documents`  | `knowledge_source_id`           | `knowledge_sources.id`    | Restrict      |
| `knowledge_documents`  | `uploaded_by`                   | `users.id`                | Set null      |
| `document_chunks`      | `knowledge_document_id`         | `knowledge_documents.id`  | Cascade       |
| `faqs`                 | `knowledge_category_id`         | `knowledge_categories.id` | Restrict      |
| `faqs`                 | `created_by`                    | `users.id`                | Set null      |
| `message_sources`      | `document_chunk_id`             | `document_chunks.id`      | Restrict      |
| `message_sources`      | `agent_conversation_message_id` | Laravel AI SDK message    | Sesuaikan SDK |
| `message_feedback`     | `user_id`                       | `users.id`                | Cascade       |
| `message_feedback`     | `agent_conversation_message_id` | Laravel AI SDK message    | Sesuaikan SDK |
| `unanswered_questions` | `user_id`                       | `users.id`                | Set null      |
| `unanswered_questions` | `assigned_to`                   | `users.id`                | Set null      |
| `unanswered_questions` | `agent_conversation_message_id` | Laravel AI SDK message    | Sesuaikan SDK |

---

# 18. Relasi Eloquent

## Role

```text
Role
└── hasMany User
```

Method:

```php
users()
```

---

## User

```text
User
├── belongsTo Role
├── hasMany KnowledgeDocument sebagai uploader
├── hasMany Faq sebagai creator
├── hasMany MessageFeedback
├── hasMany UnansweredQuestion
└── hasMany UnansweredQuestion sebagai assignee
```

Method:

```php
role()
uploadedDocuments()
createdFaqs()
messageFeedback()
unansweredQuestions()
assignedUnansweredQuestions()
```

---

## KnowledgeCategory

```text
KnowledgeCategory
├── hasMany KnowledgeSource
└── hasMany Faq
```

Method:

```php
sources()
faqs()
```

---

## KnowledgeSource

```text
KnowledgeSource
├── belongsTo KnowledgeCategory
└── hasMany KnowledgeDocument
```

Method:

```php
category()
documents()
```

---

## KnowledgeDocument

```text
KnowledgeDocument
├── belongsTo KnowledgeSource
├── belongsTo User sebagai uploader
└── hasMany DocumentChunk
```

Method:

```php
source()
uploader()
chunks()
```

---

## DocumentChunk

```text
DocumentChunk
├── belongsTo KnowledgeDocument
└── hasMany MessageSource
```

Method:

```php
document()
messageSources()
```

---

## Faq

```text
Faq
├── belongsTo KnowledgeCategory
└── belongsTo User sebagai creator
```

Method:

```php
category()
creator()
```

---

## MessageSource

```text
MessageSource
├── belongsTo DocumentChunk
└── belongsTo Laravel AI SDK Message
```

Method:

```php
chunk()
message()
```

---

## MessageFeedback

```text
MessageFeedback
├── belongsTo User
└── belongsTo Laravel AI SDK Message
```

Method:

```php
user()
message()
```

---

## UnansweredQuestion

```text
UnansweredQuestion
├── belongsTo User
├── belongsTo User sebagai assignee
└── belongsTo Laravel AI SDK Message
```

Method:

```php
user()
assignee()
message()
```

---

# 19. Urutan Migration

Urutan migration yang direkomendasikan:

```text
1. create_roles_table

2. create_users_table
   atau
   add_role_and_profile_fields_to_users_table

3. create_password_reset_tokens_table
4. create_sessions_table

5. migration Laravel AI SDK

6. create_knowledge_categories_table
7. create_knowledge_sources_table
8. create_knowledge_documents_table
9. create_document_chunks_table

10. add_embedding_to_document_chunks_table
    hanya setelah dimensi embedding diketahui

11. create_faqs_table
12. create_message_sources_table
13. create_message_feedback_table
14. create_unanswered_questions_table
```

Jika tabel `users` dan migration Laravel AI SDK sudah pernah dijalankan:

- jangan mengubah migration lama;
- buat migration tambahan;
- sesuaikan foreign key dengan struktur yang sudah ada.

---

# 20. Index yang Direkomendasikan

## `roles`

```text
unique(slug)
index(is_active)
```

## `users`

```text
unique(email)
index(role_id)
index(user_type)
index(status)
index(last_login_at)
```

## `knowledge_categories`

```text
unique(slug)
index(is_active)
index(sort_order)
```

## `knowledge_sources`

```text
unique(slug)
index(knowledge_category_id)
index(source_type)
index(is_official)
index(is_active)
```

## `knowledge_documents`

```text
unique(object_key)
unique(knowledge_source_id, slug)

index(knowledge_source_id)
index(uploaded_by)
index(status)
index(is_active)
index(effective_at)
index(expires_at)
index(checksum)
```

## `document_chunks`

```text
unique(knowledge_document_id, chunk_index)

index(knowledge_document_id)
index(content_hash)
index(page_number)
```

## `faqs`

```text
index(knowledge_category_id)
index(created_by)
index(is_active)
index(priority)
index(published_at)
```

## `message_sources`

```text
unique(agent_conversation_message_id, document_chunk_id)

index(agent_conversation_message_id)
index(document_chunk_id)
index(retrieval_rank)
```

## `message_feedback`

```text
unique(user_id, agent_conversation_message_id)

index(agent_conversation_message_id)
index(user_id)
index(rating)
index(reason)
```

## `unanswered_questions`

```text
index(agent_conversation_message_id)
index(user_id)
index(reason)
index(status)
index(assigned_to)
index(created_at)
```

---

# 21. Tabel Inti MVP

Tabel yang wajib tersedia pada MVP:

```text
roles
users
password_reset_tokens
sessions

Laravel AI SDK conversations
Laravel AI SDK messages

knowledge_categories
knowledge_sources
knowledge_documents
document_chunks
faqs

message_sources
message_feedback
unanswered_questions
```

---

# 22. Tabel yang Belum Diperlukan

Tabel berikut belum dibuat pada fase awal:

```text
ingestion_jobs
ai_usage_logs
audit_logs
notifications
document_versions
api_tokens
website_crawlers
```

Tabel tersebut dapat ditambahkan setelah sistem utama stabil.

---

# 23. Keputusan Struktur Database

```text
Authentication
- Role disimpan pada tabel roles.
- Role terdiri dari admin dan user.
- User type terdiri dari student, alumni, dan other.
- Status user terdiri dari active dan inactive.
- User menggunakan soft delete.

Knowledge Management
- Category memiliki banyak source.
- Source memiliki banyak document.
- Document memiliki banyak chunk.
- FAQ langsung terhubung dengan category.
- File document tidak disimpan sebagai binary di database.

AI dan RAG
- Conversation dan message menggunakan Laravel AI SDK.
- Chunk menyimpan teks dan embedding.
- Satu jawaban dapat memiliki banyak message source.
- Feedback terhubung langsung ke message assistant.
- Pertanyaan tanpa jawaban disimpan di unanswered questions.

Storage
- Database hanya menyimpan metadata file.
- File asli disimpan di Cloudflare R2.

Embedding
- Embedding menggunakan pgvector.
- Dimensi vector harus mengikuti model embedding.
- Dimensi vector tidak boleh ditentukan sebelum model dipilih.
```

---

# 24. Hal yang Tidak Boleh Dilakukan

```text
- Jangan membuat role langsung sebagai string pada users tanpa tabel roles.
- Jangan membuat database enum PostgreSQL.
- Jangan membuat ulang tabel conversation Laravel AI SDK.
- Jangan membuat tabel chat_messages custom jika SDK sudah menyediakannya.
- Jangan mengubah migration lama yang sudah dijalankan.
- Jangan menyimpan file PDF atau DOCX sebagai binary di PostgreSQL.
- Jangan menebak dimensi embedding.
- Jangan menggunakan cascade delete di luar aturan dokumen.
- Jangan menghapus histori chat ketika dokumen diarsipkan.
- Jangan membuat fitur di luar struktur database pada fase ini.
```
