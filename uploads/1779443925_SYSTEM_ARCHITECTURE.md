# Complete System Architecture

EngageAI leverages a highly decoupled, modern dual-layer architecture: a highly responsive client-side Single Page Application (SPA) built using React and Vite, and a high-performance RESTful API micro-backend built using Python and Flask.

---

## 1. Architectural Blueprint

The system employs a client-server architecture. All user requests originate from the React client, flow through an authenticated gateway (JWT check), and are executed by Python-based controllers that interact with MongoDB. A special database safety wrapper handles graceful fallbacks.

```mermaid
graph TD
    %% Styling
    classDef client fill:#3b82f6,stroke:#1e3a8a,stroke-width:2px,color:#fff;
    classDef server fill:#7c3aed,stroke:#4c1d95,stroke-width:2px,color:#fff;
    classDef database fill:#10b981,stroke:#064e3b,stroke-width:2px,color:#fff;
    classDef ml fill:#ec4899,stroke:#5c0d38,stroke-width:2px,color:#fff;

    subgraph Frontend_Client ["Vite + React Frontend (SPA)"]
        UI[CSS-Mesh Glassmorphic UI]:::client
        Router[React Router v6]:::client
        State[AuthContext / ThemeContext]:::client
        Charts[Recharts / Reusable Components]:::client
    end

    subgraph Backend_API ["Flask Server API (Port 5000)"]
        Gateway[JWT Auth Middleware]:::server
        Blueprints[Blueprints Router]:::server
        Controllers[Controller Layer]:::server
        
        subgraph Machine_Learning_Engine ["AI Engines"]
            AttritionML[Random Forest Classifier]:::ml
            Forecaster[Financial projecting]:::ml
            Sentiment[Sentiment Lexicon NLP]:::ml
        end
    end

    subgraph Database_Storage ["Storage Layer"]
        DBWrapper{db.py Resilience Wrapper}:::database
        MongoDB[(MongoDB Database)]:::database
        MockDB[(InMemory Mock Database)]:::database
    end

    %% Flow Arrows
    UI --> Router
    UI --> State
    UI --> Charts
    Router -- Axios HTTP Requests (Bearer JWT) --> Gateway
    Gateway --> Blueprints
    Blueprints --> Controllers
    Controllers --> AttritionML
    Controllers --> Forecaster
    Controllers --> Sentiment
    Controllers --> DBWrapper
    DBWrapper -- Connection OK --> MongoDB
    DBWrapper -- Connection Failure --> MockDB
```

---

## 2. Frontend Architecture (Vite + React)

The client application is built to load instantly, keep state synchronization minimal, and adapt perfectly to any device footprint.

### Key Characteristics
1. **Single Page Shell Pattern**: The entire application shell loads once. The navigation and subpages are dynamically mounted by the Virtual DOM without trigger-reloading the browser.
2. **Context-Driven State Pipeline**:
   - `AuthContext`: Tracks JWT token strings, parses claims (user name, email, role, department), and persists credentials across browser reloads via `localStorage`.
   - `ThemeContext`: Toggles global color states (cosmic dark theme / clean high-contrast layouts) by modifying CSS variables dynamically on the `:root` document element.
   - `NotificationContext`: Governs a real-time, stateful in-app alert and floating toast system. Dynamically seeds role-based alerts on authorization transitions (e.g. CSAT drop notices for Admins, attrition warnings for HR, tasks for Employees) and triggers animated toast flyouts on user actions (clock-in, ledger logs, survey submissions) with self-destruct timers.
3. **Glassmorphic Presentation System**: Visual excellence achieved through highly structured vanilla CSS variables (`--bg-primary`, `--bg-card`, `--shadow-glow-purple`) combined with real-time backdrop blur filter computations.
4. **Data Visualization Layer**: Utilizes Recharts, a lightweight library optimized for React, to compute responsive rendering matrices for employee engagement percentages, historical mood lines, and business revenues.

---

## 3. Backend Architecture (Flask Blueprint Engine)

The backend is built around clean separation of concerns using the **Controller-Routing-Middleware** pattern.

```
Incoming Request ──► [Auth Middleware (JWT Check)] ──► [Blueprint Route] ──► [Controller Logic] ──► [Database Layer]
```

### Routing Blueprints
The API is divided into distinct, isolated domain namespaces registered under `/api`:
- **Auth (`/api/auth`)**: User registrations and login token signing.
- **Employees (`/api/employees`)**: Profile updates, attendance check-ins, check-outs, and history tracking.
- **Surveys (`/api/surveys`)**: Submission of pulse ratings, text comments, and retrieval of survey analytics.
- **Clients (`/api/clients`)**: Accounts, contact cards, revenues, and client satisfaction coefficients.
- **Accounts (`/api/accounts`)**: Financial ledgers, transaction records, invoicing, and employee payroll tracking.
- **AI Analytics (`/api/ai`)**: Retention predictions, financial forecast matrices, and client satisfaction risks.

### Resilient Database Wrapper
A critical reliability feature of EngageAI is its fallback database connector (`db.py`).
- **Standard Mode**: Connects to the local/production MongoDB server using standard `MongoClient` connection strings.
- **Resilient Fallback Mode**: If MongoDB is unavailable (e.g., during development or database server downtime), the system intercepts database exception calls and transparently binds a mock database in memory. This allows front-end developers, HR staff, and business prospects to experience the full operational capability of the platform with zero system crashes.

---

## 4. Authentication Flow (JSON Web Tokens)

EngageAI utilizes stateless, cryptographically secure JWT authentication.

```mermaid
sequenceDiagram
    autonumber
    actor Employee as User / Admin
    participant Client as React SPA Client
    participant Auth as Auth Route & Controller
    participant DB as MongoDB / MockDB

    Employee->>Client: Input credentials (email & password)
    Client->>Auth: POST /api/auth/login (JSON Body)
    Auth->>DB: Query user document by email
    DB-->>Auth: User record (including hashed_password)
    Auth->>Auth: Verify password via bcrypt.checkpw()
    
    alt Verification Successful
        Auth->>Auth: Generate JWT (User ID, Name, Role, Dept, Expire 24H)
        Auth-->>Client: HTTP 200 (JWT string + User metadata JSON)
        Client->>Client: Save JWT to localStorage & mount Sidebar Nav
    else Invalid Credentials
        Auth-->>Client: HTTP 401 (Error: Invalid email or password)
        Client-->>Employee: Render error toast notification
    end
```

### Subsequent Request Lifecycle (With Token)
For all subsequent requests:
- The React client extracts the JWT from `localStorage` and appends it to the HTTP header:
  `Authorization: Bearer <jwt-token-string>`
- The backend `token_required` decorator intercepts the request, verifies the signature using `Config.JWT_SECRET_KEY`, and extracts the claims.
- The `role_required` decorator checks the decoded claims to verify permissions before executing the API request.

---

## 5. System Communication & API Flow

When a developer submits daily pulse feedback, the data flows across multiple layers of the system architecture:

```mermaid
sequenceDiagram
    autonumber
    actor Dev as Software Developer
    participant Client as React Client Page (Surveys.jsx)
    participant Middleware as Auth Middleware (JWT Decrypter)
    participant SurveyCtrl as Survey Controller (survey_controller.py)
    participant NLP as Sentiment Analyzer (sentiment_analyzer.py)
    participant DB as Database Collection (db.surveys)
    
    Dev->>Client: Complete ratings and type written comment
    Client->>Client: Extract JWT, form payload, validate values
    Client->>Middleware: POST /api/surveys/submit (Header: Bearer token)
    
    alt Token Invalid/Expired
        Middleware-->>Client: HTTP 401 (Invalid Token)
        Client->>Client: Purge localStorage, redirect to /login
    else Token Valid
        Middleware->>SurveyCtrl: Pass active user document reference
        SurveyCtrl->>NLP: Extract feedback text for sentiment analysis
        NLP-->>SurveyCtrl: Return polarity (-1.0 to +1.0) & category (Positive/Negative/Neutral)
        SurveyCtrl->>DB: Insert survey document
        DB-->>SurveyCtrl: Insert confirmation (InsertResult)
        SurveyCtrl-->>Client: HTTP 201 (Success response + sentiment metadata)
        Client-->>Dev: Render success message & show custom sentiment indicator
    end
```

---

## 6. Full Request/Response Cycle

The pipeline below details how every endpoint request is handled, from the user clicking a button in the UI to the database returning the matching records.

```
   [Browser Interaction]
             │
             ▼
   [Axios Request Setup] (Intercepts, injects Bearer JWT, sets headers)
             │
             ▼
    [Network Transport] (RESTful protocol over HTTP/HTTPS)
             │
             ▼
    [Flask CORS Filter] (Validates origins, request methods, and headers)
             │
             ▼
    [Token Decorator] (Extracts signature, decodes JWT claims, validates expiration)
             │
             ▼
    [Role Gatekeeper] (Verifies RBAC rules against claims)
             │
             ▼
    [Controller Route] (Performs business logic, sanitizes input payloads)
             │
             ▼
    [Database Router] (db.py selects MongoDB or mock fallback collection)
             │
             ▼
    [ML Analysis Engine] (Applies Scikit-Learn predictions, sentiment analysis)
             │
             ▼
    [JSON Serialization] (Safely converts object IDs and dates, sets status code)
             │
             ▼
    [Axios Response Handler] (Processes response status, updates state providers)
             │
             ▼
     [Virtual DOM Render] (Vite state refresh, updates interactive Recharts visualizers)
```
