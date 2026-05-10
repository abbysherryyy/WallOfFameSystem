# Laravel Models Documentation

Generated on: 2025-07-08 20:14:27

## Competition

**Table:** `competitions`

**Primary Key:** `id`

### Database Columns
| Column | Type | Nullable | Default | Attributes | Description |
|--------|------|----------|---------|------------|-------------|
| `id` | bigint | NO | NULL | AUTO_INCREMENT, UNSIGNED | [Description] |
| `title` | string | NO | NULL |  | [Description] |
| `date` | date | NO | NULL |  | [Description] |
| `description` | text | NO | NULL |  | [Description] |
| `created_at` | datetime | YES | NULL |  | [Description] |
| `updated_at` | datetime | YES | NULL |  | [Description] |

### Indexes & Constraints
- **PRIMARY KEY** (`id`)

### Eloquent Relationships

### Model Properties
**Fillable Attributes:**
- `title`
- `date`
- `description`

**Attribute Casts:**
- `id` => `int`


---

## User

**Table:** `users`

**Primary Key:** `id`

### Database Columns
| Column | Type | Nullable | Default | Attributes | Description |
|--------|------|----------|---------|------------|-------------|
| `id` | bigint | NO | NULL | AUTO_INCREMENT, UNSIGNED | [Description] |
| `name` | string | NO | NULL |  | [Description] |
| `email` | string | NO | NULL |  | [Description] |
| `email_verified_at` | datetime | YES | NULL |  | [Description] |
| `password` | string | NO | NULL |  | [Description] |
| `remember_token` | string | YES | NULL |  | [Description] |
| `created_at` | datetime | YES | NULL |  | [Description] |
| `updated_at` | datetime | YES | NULL |  | [Description] |
| `role` | string | NO | user |  | [Description] |

### Indexes & Constraints
- **PRIMARY KEY** (`id`)
- **UNIQUE** (`email`)

### Eloquent Relationships

### Model Properties
**Fillable Attributes:**
- `name`
- `email`
- `password`
- `role`

**Attribute Casts:**
- `id` => `int`
- `email_verified_at` => `datetime`
- `password` => `hashed`


---

