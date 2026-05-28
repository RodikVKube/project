# ER-диаграмма — портал «Корочки.есть»

Сущности и связи информационной системы записи на курсы ДПО.

```mermaid
erDiagram
    USERS ||--o{ REQUESTS : "оставляет"
    REQUESTS ||--o| REVIEWS : "имеет отзыв"

    USERS {
        int    id PK
        string login "уникальный, латиница+цифры, >=6"
        string password_hash
        string full_name "ФИО, кириллица"
        string phone "8(XXX)XXX-XX-XX"
        string email
        string created_at
    }

    REQUESTS {
        int    id PK
        int    user_id FK
        string course_name "курс из справочника"
        string start_date "ДД.ММ.ГГГГ"
        string payment_method "cash | transfer"
        string status "Новая | Идет обучение | Обучение завершено"
        string created_at
    }

    REVIEWS {
        int    id PK
        int    request_id FK "уникальный — 1 отзыв на заявку"
        int    rating "1..5"
        string body
        string created_at
    }
```

## Связи
- **USERS → REQUESTS** (1:М): один пользователь подаёт много заявок.
- **REQUESTS → REVIEWS** (1:0..1): по заявке возможен один отзыв, и
  только если её статус «Обучение завершено».

> Диаграмму можно открыть в любом редакторе с поддержкой Mermaid
> (VS Code + Markdown Preview Mermaid, либо https://mermaid.live).
