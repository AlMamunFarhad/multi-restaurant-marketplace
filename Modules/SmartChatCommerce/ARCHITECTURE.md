# System Architecture - SmartChatCommerce

This document explains the technical architecture and data flow of the SmartChatCommerce module.

## 1. Overview
SmartChatCommerce follows a **Modular Service-Oriented Architecture**. It is designed to be completely decoupled from the Foodigo core system while reusing its models and services.

## 2. Component Diagram
```mermaid
graph TD
    User((User)) -->|Interact| Widget[Frontend Chat Widget]
    Widget -->|AJAX POST| Controller[ChatController]
    Controller -->|Analyze| Analyzer[MessageAnalyzerService]
    Analyzer -->|Search| SearchService[ProductSearchService]
    SearchService -->|Query| DB[(Existing DB: Products/Restaurants)]
    Analyzer -->|Fallback| LocalSearch[Keyword Search]
    Controller -->|Store| MsgModel[Conversation/Message Models]
    MsgModel -->|Persist| ChatDB[(Module DB: Conversations/Messages)]
    SearchService -->|Format| CardBuilder[Product Card Builder]
    CardBuilder -->|Response| Widget
```

## 3. Request Lifecycle
1.  **Frontend Event:** User types a message and clicks send.
2.  **AJAX Request:** A JSON request is sent to `/smart-chat/send`.
3.  **Authentication:** `ChatController` checks for authenticated user (supports guests by session if needed).
4.  **Message Persistence:** The user message is stored in the `smart_chat_messages` table.
5.  **Service Processing:**
    *   `MessageAnalyzerService` parses the intent.
    *   `ProductSearchService` fetches data using existing Eloquent models (`Product`, `Restaurant`).
6.  **Response Generation:** A system message is created with metadata (product IDs, restaurant info).
7.  **Frontend Rendering:** The JS component receives the response and renders text or product cards.

## 4. Layer Responsibilities
### Controller Layer
Responsible for request validation, session management, and returning JSON responses. It coordinates between the database and the service layer.

### Service Layer
*   **MessageAnalyzerService:** The "brain" of the module. Decides if a message is a product search, a general greeting, or an order inquiry.
*   **ProductSearchService:** Interfaces with the existing `Product` module. It applies global scopes (like location) to ensure consistency with the main site.

### Repository Layer
Abstracts queries for `Conversation` and `Message` models to keep controllers thin and reusable.

## 5. Integration Points
The module integrates with the core system via:
*   **View Composers:** To inject the UI into `master.blade.php`.
*   **Eloquent Relationships:** Directly referencing `Modules\Product\App\Models\Product`.
*   **JS Hooks:** Using existing global functions like `loadProductModal(id)`.

## 6. Scalability Notes
The architecture is ready for:
*   **WebSockets:** The `ChatController` can trigger Laravel Events that broadcast to Reverb/Pusher.
*   **AI Integration:** The `MessageAnalyzerService` can be swapped with an `AIAnalyzerService` that calls external LLM APIs (DeepSeek, OpenAI).
