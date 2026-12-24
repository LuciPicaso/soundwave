# SoundWave · Схема данных

Стрелки в диаграмме показывают связи по внешним ключам. Символы у концов линии обозначают кратность связи. Полный состав индексов и ограничений приведён в [SQL](../soundwave_db.sql).

```mermaid
erDiagram
    personal |o--o{ orders : "id_personal"
    shopping_cart |o--o{ orders : "id_shopping_cart"
    users ||--o{ orders : "id_users"
    orders ||--o{ order_items : "id_order"
    products ||--o{ order_items : "id_product"
    positions ||--o{ personal : "id_position"
    categories ||--o{ products : "id_category"
    products ||--o{ shopping_cart : "id_product"
    users ||--o{ shopping_cart : "id_users"
    access_rights ||--o{ users : "id_access_rights"
    access_rights {
        int id_access_rights PK
        varchar name
    }
    categories {
        int id_category PK
        varchar name
    }
    positions {
        int id_position PK
        varchar name
    }
    personal {
        int id_personal PK
        int id_position FK
        varchar full_name
        varchar address
        varchar phone
        date birth_date
    }
    users {
        int id_users PK
        int id_access_rights FK
        varchar phone UK
        varchar password
        datetime created_at
        varchar login UK
        varchar full_name
        varchar email
    }
    products {
        int id_product PK
        int id_category FK
        varchar name
        text description
        decimal price
        varchar image
        datetime created_at
        datetime archived_at
    }
    feedback {
        int id_feedback PK
        varchar name
        varchar phone
        text message
        datetime created_at
    }
    shopping_cart {
        int id_shopping_cart PK
        int id_users FK
        int id_product FK
        int count
    }
    orders {
        int id_order PK
        int id_users FK
        int id_personal FK
        int id_shopping_cart FK
        varchar delivery_address
        varchar order_status
        datetime created_at
        enum delivery
        enum payment
    }
    order_items {
        int id_order PK, FK
        int id_product PK, FK
        varchar product_name
        int quantity
        decimal unit_price
    }
```

PK — первичный ключ, FK — внешний, UK — уникальный. В order_items первичный ключ составной (id_order, id_product). В shopping_cart пара (id_users, id_product) уникальна.

Связи orders с personal и shopping_cart необязательны и сохранены для совместимости. При оформлении сайт записывает строки в order_items, затем очищает корзину. Таблица feedback независима.

## access_rights

| Поле | Тип SQL | NULL | Ключ |
|---|---|---|---|
| id_access_rights | int(11) | нет | PK |
| name | varchar(50) | нет | — |

## categories

| Поле | Тип SQL | NULL | Ключ |
|---|---|---|---|
| id_category | int(11) | нет | PK |
| name | varchar(100) | нет | — |

## positions

| Поле | Тип SQL | NULL | Ключ |
|---|---|---|---|
| id_position | int(11) | нет | PK |
| name | varchar(100) | нет | — |

## personal

| Поле | Тип SQL | NULL | Ключ |
|---|---|---|---|
| id_personal | int(11) | нет | PK |
| id_position | int(11) | нет | FK |
| full_name | varchar(150) | нет | — |
| address | varchar(255) | да | — |
| phone | varchar(30) | да | — |
| birth_date | date | да | — |

## users

| Поле | Тип SQL | NULL | Ключ |
|---|---|---|---|
| id_users | int(11) | нет | PK |
| id_access_rights | int(11) | нет | FK |
| phone | varchar(30) | нет | UK |
| password | varchar(255) | нет | — |
| created_at | datetime | да | — |
| login | varchar(32) | да | UK |
| full_name | varchar(150) | да | — |
| email | varchar(254) | да | — |

## products

| Поле | Тип SQL | NULL | Ключ |
|---|---|---|---|
| id_product | int(11) | нет | PK |
| id_category | int(11) | нет | FK |
| name | varchar(150) | нет | — |
| description | text | да | — |
| price | decimal(10,2) | нет | — |
| image | varchar(255) | да | — |
| created_at | datetime | да | — |
| archived_at | datetime | да | — |

## feedback

| Поле | Тип SQL | NULL | Ключ |
|---|---|---|---|
| id_feedback | int(11) | нет | PK |
| name | varchar(100) | нет | — |
| phone | varchar(30) | нет | — |
| message | text | нет | — |
| created_at | datetime | да | — |

## shopping_cart

| Поле | Тип SQL | NULL | Ключ |
|---|---|---|---|
| id_shopping_cart | int(11) | нет | PK |
| id_users | int(11) | нет | FK |
| id_product | int(11) | нет | FK |
| count | int(11) | нет | — |

## orders

| Поле | Тип SQL | NULL | Ключ |
|---|---|---|---|
| id_order | int(11) | нет | PK |
| id_users | int(11) | нет | FK |
| id_personal | int(11) | да | FK |
| id_shopping_cart | int(11) | да | FK |
| delivery_address | varchar(255) | да | — |
| order_status | varchar(50) | нет | — |
| created_at | datetime | да | — |
| delivery | enum('pickup','courier') | нет | — |
| payment | enum('cash','card') | нет | — |

## order_items

| Поле | Тип SQL | NULL | Ключ |
|---|---|---|---|
| id_order | int(11) | нет | PK, FK |
| id_product | int(11) | нет | PK, FK |
| product_name | varchar(150) | нет | — |
| quantity | int(11) | нет | — |
| unit_price | decimal(10,2) | нет | — |
