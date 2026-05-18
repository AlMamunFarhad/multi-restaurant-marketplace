# DeepSeek AI Integration - SmartChatCommerce

This document outlines the planning and architecture for integrating DeepSeek AI as the primary intelligence layer for conversational product search and recommendations.

## 1. Objective
The goal is to use DeepSeek AI to transform natural language user inputs into structured search queries. The AI will handle:
*   **Intent Detection:** Is the user searching, asking for a recommendation, or just greeting?
*   **Smart Keyword Extraction:** Extracting food items, flavors, and categories.
*   **Typo Correction:** Understanding "burgr" as "burger".
*   **Recommendation Handling:** Suggesting items based on moods or vague descriptions (e.g., "something cheesy").

## 2. Core Architecture: Primary & Fallback
To ensure 100% uptime and reliability, the system follows a "Fail-Safe" approach:
*   **Primary System:** DeepSeek AI (Intelligent Parsing).
*   **Fallback System:** Manual Keyword-Based Search (Legacy Logic).

### Execution Flow:
```mermaid
graph TD
    A[User Message] --> B{AI Enabled?}
    B -- No --> C[Manual Keyword Search]
    B -- Yes --> D[DeepSeek AI Request]
    D --> E{Response Valid?}
    E -- No (Timeout/Error) --> C
    E -- Yes --> F[Extract Keywords/Intent]
    F --> G[Query ProductSearchService]
    C --> G
    G --> H[Return Results to Chat]
```

## 3. Service Structure
The AI logic is organized into specialized services within `app/Services/AI/`:

| Service | Responsibility |
|---|---|
| `DeepSeekService` | API communication, timeout handling, and fallback triggers. |
| `AIResponseParserService` | Validating and sanitizing the JSON output from AI. |
| `IntentDetectionService` | Identifying user goals (Search, Recommend, Help). |
| `AIQueryBuilderService` | Converting AI output into Eloquent query parameters. |
| `RecommendationService` | Handling mood-based or related product logic. |

## 4. AI Configuration
The module settings are managed via `config/smartchatcommerce.php`.

### Key Settings:
*   `ai_enabled`: Toggle AI functionality.
*   `ai_provider`: Default is `deepseek`.
*   `deepseek_api_key`: API key for the provider.
*   `ai_timeout`: Max seconds to wait for AI before falling back.
*   `ai_fallback_enabled`: Automatically switch to manual search on failure.

### Environment Variables (.env):
```env
AI_ENABLED=true
AI_PROVIDER=deepseek
DEEPSEEK_API_KEY=your_key_here
DEEPSEEK_API_URL=https://api.deepseek.com/v1
AI_TIMEOUT=10
```

## 5. Design & Security Rules
*   **Read-Only AI:** The AI only interprets text. It **never** has direct DB access or authority to create orders/carts.
*   **No Raw Trust:** All AI responses must be validated against a strict JSON schema before being processed.
*   **Logging:** Every AI failure, timeout, or malformed response is logged for monitoring.

## 6. Example Query Logic
**User Input:** *"I need something spicy for dinner"*
**AI Interpretation:**
*   `intent`: `product_search`
*   `keywords`: `["spicy", "dinner"]`
*   `categories`: `["main course"]`
*   `suggested_query`: `spicy burger, spicy chicken, spicy pasta`

**User Input:** *"Show me cold drinks"*
**AI Interpretation:**
*   `intent`: `category_search`
*   `categories`: `["beverages"]`
*   `keywords`: `["cold", "drink", "juice", "soda"]`
