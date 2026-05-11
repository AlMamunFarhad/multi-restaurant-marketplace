# Service Structure - SmartChatCommerce

The module follows a strict service-oriented pattern to keep the logic decoupled and testable.

## 1. Core Services

### `MessageAnalyzerService`
*   **Location:** `App/Services/MessageAnalyzerService.php`
*   **Responsibility:** Interprets raw text input.
*   **Key Methods:**
    *   `analyze(string $message)`: Main entry point. Returns a payload with message type and data.
    *   `detectIntent()`: (Internal) Uses regex and keyword mapping to determine user intent.

### `ProductSearchService`
*   **Location:** `App/Services/ProductSearchService.php`
*   **Responsibility:** Executing queries against the product database.
*   **Key Methods:**
    *   `search(string $keyword)`: Performs a keyword search on translations and names.
    *   `formatForChat(Product $product)`: Transforms a Product model into a lightweight array for JSON responses.
    *   `getPopularProducts()`: Fallback logic for empty searches.

## 2. AI Service Layer
Located in `App/Services/AI/`, these services manage the intelligent search flow:

| Service | Responsibility |
|---|---|
| `DeepSeekService` | Managing API calls to DeepSeek and handling connectivity errors. |
| `AIResponseParserService` | Parsing and validating JSON output from the AI. |
| `IntentDetectionService` | Categorizing user messages (Search vs Greetings). |
| `AIQueryBuilderService` | Converting extracted data into SQL-ready parameters. |

## 3. Infrastructure Services

### `ProductCardBuilderService` (Future)
*   **Responsibility:** Generating HTML/JSON structures for complex product cards including addons and offers.

## 3. Communication Pattern
The controller **must not** contain search logic or AI parsing. It acts as a middleman.

**Correct Flow:**
`Controller` -> `MessageAnalyzerService` -> `ProductSearchService` -> `Product Model`

## 4. Extension Rules
1.  **New Intents:** To add a new intent (e.g., "Check Order Status"), add a new condition in `MessageAnalyzerService` and a corresponding method in a new `OrderLookupService`.
2.  **AI Swap:** To replace keyword search with AI, create an `AIService` and inject it into the `MessageAnalyzerService`.

## 5. Coding Standards
*   All services must be type-hinted.
*   Business exceptions should be thrown in services and caught in controllers.
*   Models should remain "thin" (no business logic).
