# API Flow - SmartChatCommerce

This document outlines the communication flow between the frontend chat widget and the backend API.

## 1. Endpoints

### `POST /smart-chat/send`
Sends a message to the system.
*   **Request Body:**
    ```json
    {
      "message": "I want a burger",
      "restaurant_id": 5 (optional)
    }
    ```
*   **Success Response (200):**
    ```json
    {
      "user_message": { "id": 101, "message": "I want a burger", ... },
      "system_message": {
        "id": 102,
        "message": "I found these for you:",
        "type": "product_list",
        "metadata": [ { "id": 1, "name": "Classic Burger", ... } ]
      }
    }
    ```

### `GET /smart-chat/history`
Retrieves the active conversation history.
*   **Success Response (200):**
    ```json
    {
      "messages": [
        { "sender_type": "user", "message": "hello", ... },
        { "sender_type": "system", "message": "Hi! How can I help?", ... }
      ]
    }
    ```

## 2. Frontend Lifecycle
1.  **Mount:** The JS script in `chat-widget.blade.php` initializes and sets up event listeners.
2.  **Polling/Fetching:** On load, it calls `/history` to populate previous messages.
3.  **Sending:** On user input, it shows the message instantly (optimistic UI) and calls `/send`.
4.  **Handling Responses:**
    *   If `type == 'text'`, append a text bubble.
    *   If `type == 'product_list'`, iterate through `metadata` and render `sc-product-card` components.

## 3. Integration with Cart API
When the user clicks "Add to Cart" inside the chat:
1.  It calls the existing global function `loadProductModal(id)`.
2.  This function makes an AJAX call to the core system's `get-single-product` route.
3.  The core system's modal handles the rest of the flow (Addon selection -> Add to Cart).

## 4. Error States
*   **422 Unprocessable Content:** Validation error (message empty).
*   **401 Unauthorized:** If the system requires login (current config allows guests).
*   **500 Server Error:** General backend failure; frontend displays a retry message.
