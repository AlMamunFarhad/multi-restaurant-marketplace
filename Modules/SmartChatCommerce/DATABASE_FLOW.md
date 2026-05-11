# Database Flow - SmartChatCommerce

This document details the database schema and relationships used by the SmartChatCommerce module.

## 1. New Tables

### `smart_chat_conversations`
Used to track individual chat sessions.
| Field | Type | Description |
|---|---|---|
| id | bigint | Primary Key |
| user_id | bigint | Foreign Key (users) |
| restaurant_id | bigint | Optional context |
| status | string | active/closed |
| last_message_id | bigint | For quick history preview |
| timestamps | - | created_at, updated_at |

### `smart_chat_messages`
Stores individual messages within a conversation.
| Field | Type | Description |
|---|---|---|
| id | bigint | Primary Key |
| conversation_id | bigint | Foreign Key (smart_chat_conversations) |
| sender_type | string | user, system, restaurant |
| sender_id | bigint | User ID or null for system |
| message | text | The message content |
| type | string | text, product_list, order_status |
| metadata | json | Structured data (Product IDs, etc.) |
| timestamps | - | created_at, updated_at |

## 2. Relationships

```mermaid
erDiagram
    USER ||--o{ CONVERSATION : "starts"
    CONVERSATION ||--o{ MESSAGE : "contains"
    CONVERSATION ||--o| RESTAURANT : "linked to"
    PRODUCT ||--o{ MESSAGE : "suggested in"
```

## 3. Reused Tables (Read-Only)
The module queries the following existing tables but does **not** modify them:
*   `products` & `product_translations`: For product data.
*   `restaurants`: For vendor information.
*   `categories` & `cuisines`: For search categorization.

## 4. Write Integration (Existing Tables)
When a user adds to cart from chat, the module writes to:
*   `carts`: Reusing existing cart logic.
*   `cart_addons`: Reusing existing addon selection logic.

## 5. Indexing Strategy
*   `conversation_id` in `messages` table is indexed for fast history loading.
*   `user_id` and `status` in `conversations` are indexed to quickly find the active session.
