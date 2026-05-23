# API Documentation

All API communications are RESTful, utilizing JSON payloads, standardized HTTP status codes, and bearer token authorization in request headers.

---

## 1. Request Standards & Globals
- **Base URL**: `http://localhost:5000/api` or `/api` (when served behind a Vite proxy)
- **Headers**:
  - `Content-Type: application/json`
  - `Authorization: Bearer <JWT_Token_String>`
- **Response Formats**: Standardized JSON objects.

---

## 2. API Endpoint Matrix

The table below lists the available endpoints, the required authentication roles, and their functions.

| Method | Endpoint Route | Auth Required | Allowed Roles | Description |
| :--- | :--- | :---: | :--- | :--- |
| **POST** | `/auth/register` | No | Anonymous | Register a new user account. |
| **POST** | `/auth/login` | No | Anonymous | Authenticate credentials and receive a JWT. |
| **GET** | `/employees/all` | Yes | `HR`, `Admin` | Fetch all employee profiles. |
| **PUT** | `/employees/profile` | Yes | All Roles | Update the logged-in user's profile details. |
| **POST** | `/employees/check-in` | Yes | All Roles | Log the current date's check-in timestamp. |
| **POST** | `/employees/check-out` | Yes | All Roles | Log the current date's check-out timestamp. |
| **GET** | `/employees/attendance/history`| Yes| All Roles | Fetch attendance history for the logged-in user. |
| **POST** | `/surveys/submit` | Yes | All Roles | Submit survey responses and written feedback. |
| **GET** | `/surveys/results` | Yes | `HR`, `Admin` | Fetch survey results and sentiment data. |
| **GET** | `/clients` | Yes | `HR`, `Admin` | Fetch the client list. |
| **POST** | `/clients` | Yes | `HR`, `Admin` | Add a new client record. |
| **PUT** | `/clients/<client_id>`| Yes | `HR`, `Admin` | Update client details by ID. |
| **DELETE**| `/clients/<client_id>`| Yes | `HR`, `Admin` | Delete a client record by ID. |
| **GET** | `/clients/analytics` | Yes | `HR`, `Admin` | Fetch client portfolio financial statistics. |
| **GET** | `/accounts/summary` | Yes | `Admin` | Fetch income, expenses, and net profit ledger totals. |
| **GET** | `/accounts/transactions`| Yes | `Admin` | Fetch the financial transaction history. |
| **POST** | `/accounts/transactions`| Yes | `Admin` | Record a new financial transaction. |
| **GET** | `/accounts/payroll` | Yes | `Admin` | Fetch team payroll records. |
| **GET** | `/accounts/invoices` | Yes | `Admin` | Fetch client invoice summaries. |
| **POST** | `/accounts/invoices` | Yes | `Admin` | Create a new client invoice. |
| **GET** | `/ai/attrition` | Yes | `HR`, `Admin` | Calculate employee attrition risks. |
| **GET** | `/ai/forecast` | Yes | `Admin` | Run financial forecasts. |
| **GET** | `/ai/satisfaction` | Yes | `HR`, `Admin` | Fetch client satisfaction projections. |

---

## 3. Comprehensive Payload Documentation

### 1. User Login
Authenticates a user's credentials and returns a JWT.

- **Route**: `POST /api/auth/login`
- **Auth Required**: No
- **Request Payload**:
  ```json
  {
    "email": "priya@engageai.com",
    "password": "mypassword123"
  }
  ```
- **Success Response (200 OK)**:
  ```json
  {
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "user": {
      "id": "60d5ec4b1a43a228f41e54a1",
      "name": "Priya Sharma",
      "email": "priya@engageai.com",
      "role": "Employee",
      "department": "Engineering",
      "position": "Senior Engineer"
    }
  }
  ```
- **Error Response (401 Unauthorized)**:
  ```json
  {
    "message": "Invalid email or password"
  }
  ```

---

### 2. User Registration
Registers a new user account in the system.

- **Route**: `POST /api/auth/register`
- **Auth Required**: No
- **Request Payload**:
  ```json
  {
    "email": "arjun@engageai.com",
    "password": "securepassword",
    "name": "Arjun Mehta",
    "role": "Employee",
    "department": "Engineering",
    "position": "Product Manager",
    "salary": 85000,
    "tenure": 2.1
  }
  ```
- **Success Response (201 Created)**:
  ```json
  {
    "message": "User registered successfully",
    "user_id": "60d5ec4b1a43a228f41e54a2"
  }
  ```

---

### 3. Submit Survey & Written Feedback
Submits an employee's survey responses and written feedback, running real-time NLP sentiment analysis.

- **Route**: `POST /api/surveys/submit`
- **Auth Required**: Yes (All Roles)
- **Request Payload**:
  ```json
  {
    "responses": {
      "satisfaction": 4,
      "workload": 3,
      "environment": 5
    },
    "feedback_text": "I really love the flexible working options and direct impact of my coding work."
  }
  ```
- **Success Response (201 Created)**:
  ```json
  {
    "message": "Survey responses submitted successfully",
    "sentiment_detected": "Positive",
    "sentiment_score": 0.8
  }
  ```

---

### 4. Fetch AI Attrition Risks
Calculates employee retention metrics and lists contributing flight risk factors.

- **Route**: `GET /api/ai/attrition`
- **Auth Required**: Yes (`HR`, `Admin` only)
- **Success Response (200 OK)**:
  ```json
  [
    {
      "name": "Priya Sharma",
      "department": "Engineering",
      "risk_probability": 18.5,
      "risk_level": "Low",
      "contributing_factors": [
        "No major risk indicators detected"
      ]
    },
    {
      "name": "Rahul Gupta",
      "department": "Sales",
      "risk_probability": 72.4,
      "risk_level": "High",
      "contributing_factors": [
        "Low attendance record",
        "Negative/Neutral daily mood trends",
        "Low survey engagement rating"
      ]
    }
  ]
  ```

---

### 5. Fetch Financial Projections
Calculates next month's revenues, expenses, and net profit trends, along with budget risk indicators.

- **Route**: `GET /api/ai/forecast`
- **Auth Required**: Yes (`Admin` only)
- **Success Response (200 OK)**:
  ```json
  {
    "projected_revenue": 257250.0,
    "projected_expenses": 137700.0,
    "projected_net_profit": 119550.0,
    "budget_risk_level": "Low",
    "confidence_score": 88.5
  }
  ```

---

### 6. Create Client Invoices
Creates billing records for client services.

- **Route**: `POST /api/accounts/invoices`
- **Auth Required**: Yes (`Admin` only)
- **Request Payload**:
  ```json
  {
    "client_name": "Aura Tech Inc.",
    "amount": 145000.0,
    "invoice_number": "INV-2026-001",
    "status": "Paid",
    "due_date": "2026-05-31T23:59:59Z"
  }
  ```
- **Success Response (201 Created)**:
  ```json
  {
    "message": "Invoice created successfully",
    "invoice_id": "60d5ec4b1a43a228f41e54a9"
  }
  ```
