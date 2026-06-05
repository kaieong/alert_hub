# AlertHub — Multi-Tenant Alert Management Platform

AlertHub is a production-grade multi-tenant platform designed to receive webhook events from external services (GitHub, Stripe, monitoring tools), process them through configurable rules, and deliver notifications to subscribers.

## **Architecture Overview**

### **1. Multi-Tenancy & Isolation**
- **Organization-Based Scoping**: Organizations are the primary tenants. All data is scoped to an `Organization` resolved via a `Bearer` API token.
- **Project-Level Scoping**: Within each organization, entities like `Subscribers`, `AlertRules`, and `Notifications` are further scoped to specific `Projects`.
- **Middleware Enforcement**: Strict isolation is enforced via `ResolveOrganization` and `EnsureProjectBelongsToOrganization` middleware.

### **2. Alert Processing Pipeline (Chain of Responsibility)**
Incoming webhooks are processed through a sophisticated handler chain:
- **Deduplication**: Prevents duplicate processing within a 5-minute window.
- **Validation**: Ensures payload integrity based on source type.
- **Subscriber Matching**: Resolves recipients using the legacy `SubscriberResolver`.
- **Rule Evaluation**: Matches events against active project rules based on `source_type`, `event_type`, and `repository.full_name`/`last_payment_error.code`/`severity` defined in the rule.
- **Dispatch**: Logs notifications and queues delivery jobs.

### **3. Event-Driven Side Effects**
- **Real-time Stats**: Automatically increments subscriber notification counts and updates last notified timestamps.
- **Escalation Logic**: Detects high-frequency alerts and auto-escalates notification status based on predefined thresholds.

---

## **Setup Instructions**

1. **Clone & Install**:
   ```bash
   composer install
   npm install && npm run dev
   ```

2. **Environment Setup**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Migration & Seeding**:
   ```bash
   # This will create 5 organizations with multiple projects and sample data
   php artisan migrate:fresh --seed
   ```

4. **Queue Worker**:
   ```bash
   php artisan queue:work
   ```

---

## **API Documentation**

### **Authentication**
All private API endpoints require an `Authorization` header:
`Authorization: Bearer {org_api_token}`

### **Endpoints**

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/projects` | List organization's projects |
| `POST` | `/api/projects` | Create a new project |
| `GET` | `/api/projects/{id}` | Get project detail |
| `PUT` | `/api/projects/{id}` | Update a project |
| `GET` | `/api/projects/{id}/subscribers` | List project subscribers |
| `POST` | `/api/projects/{id}/subscribers` | Create a subscriber |
| `GET` | `/api/projects/{id}/notifications` | List project notifications |
| `POST` | `/api/projects/{id}/alert-rules` | Create an alert rule |
| `GET` | `/api/projects/{id}/alert-rules` | List alert rules |
| `POST` | `/api/projects/{id}/webhook-sources` | Register a webhook source |

### **API Reference**

#### **1. Projects**

**Create Project**
`POST /api/projects`
- **Request Body**:
```json
{
    "name": "Payment Service",
    "description": "Core payment processing project"
}
```
- **Response**:
```json
{
    "data": {
        "id": 1,
        "uuid": "550e8400-e29b-41d4-a716-446655440000",
        "name": "Payment Service",
        "description": "Core payment processing project",
        "created_at": "2024-01-01T10:00:00Z"
    }
}
```

**Update Project**
`PUT /api/projects/{id}`
- **Request Body**:
```json
{
    "name": "Updated Payment Service",
    "description": "Updated description"
}
```
- **Response**: Same as Create Project.

**Project Detail (with includes)**
`GET /api/projects/{id}?includes=subscribers,alert_rules`
- **Response**:
```json
{
    "data": {
        "id": 1,
        "uuid": "550e8400-e29b-41d4-a716-446655440000",
        "name": "Payment Service",
        "description": "Core payment processing project",
        "subscribers": [
            {
                "id": 1,
                "email": "jane@example.com",
                "name": "Jane Dev"
            }
        ], 
        "alert_rules": [
            {
                "id": 1,
                "name": "Critical GitHub Pushes"
            }
        ]
    }
}
```

#### **2. Subscribers**

**Create Subscriber**
`POST /api/projects/{id}/subscribers`
- **Request Body**:
```json
{
    "email": "jane@example.com",
    "external_id": "janedev",
    "name": "Jane Dev",
    "metadata": {
        "department": "Engineering"
    }
}
```
- **Response**:
```json
{
    "data": {
        "id": 1,
        "email": "jane@example.com",
        "external_id": "janedev",
        "name": "Jane Dev",
        "notification_count": 0,
        "engagement_score": 0.0,
        "metadata": { "department": "Engineering" }
    }
}
```

**List Subscribers**
`GET /api/projects/{id}/subscribers`
- **Response**: 
```json
{
    "data": [
        {
            "id": 1,
            "email": "jane@example.com",
            "external_id": "janedev",
            "name": "Jane Dev",
            "notification_count": 12,
            "last_notified_at": "2024-01-15T10:30:00Z",
            "engagement_score": 0.85,
            "metadata": { "department": "Engineering" },
            "created_at": "2024-01-01T12:00:00Z",
            "updated_at": "2024-01-15T10:30:00Z"
        }
    ],
    "links": { "first": "...", "last": "...", "prev": null, "next": "..." },
    "meta": { "current_page": 1, "from": 1, "last_page": 5, "path": "...", "per_page": 15, "to": 15, "total": 75 }
}
```

#### **3. Alert Rules**

**Create Alert Rule**
`POST /api/projects/{id}/alert-rules`
- **Request Body**:
```json
{
    "name": "Critical GitHub Pushes",
    "source_type": "github",
    "event_type": "push",
    "conditions": {
        "full_name": "acme/payment-service"
    },
    "action": "notify",
    "priority": "high",
    "is_active": 1
}
```
- **Response**:
```json
{
    "data": {
        "id": 1,
        "name": "Critical GitHub Pushes",
        "source_type": "github",
        "event_type": "push",
        "conditions": { "full_name": "acme/payment-service" },
        "action": "notify",
        "priority": "high",
        "is_active": true
    }
}
```
**Alert Rule List**
`GET /api/projects/{id}/alert-rules`
```json
{
    "data": [
        {
            "id": 1,
            "name": "Critical GitHub Pushes",
            "source_type": "github",
            "event_type": "push",
            "conditions": { "full_name": "acme/payment-service" },
            "action": "notify",
            "priority": "high",
            "is_active": true,
            "created_at": "2024-01-01T10:00:00Z",
            "updated_at": "2024-01-01T10:00:00Z"
        }
    ]
}
```

#### **4. Webhook Sources**

**Register Webhook Source**
`POST /api/projects/{id}/webhook-sources`
- **Request Body**:
```json
{
    "source_key": "github-deployment",
    "source_type": "github",
    "name": "Main GitHub Repo",
    "signing_secret": "0f1225f2f58f338a1f8c6ba8f68cd6cdca07b972d55436b51c479326b8b8684cqs",
    "event_mappings": {
        "push": "deployment.created"
    },
    "is_active": 1
}
```
- **Response**:
```json
{
    "data": {
        "id": 1,
        "source_key": "github-deployment",
        "source_type": "github",
        "name": "Main GitHub Repo",
        "event_mappings": { "push": "deployment.created" },
        "is_active": true,
        "created_at": "2024-01-01T10:00:00Z"
    }
}
```

#### **5. Notifications**

**List Notifications**
`GET /api/projects/{id}/notifications`
- **Response**:
```json
{
    "data": [
        {
            "id": 1,
            "uuid": "7f8b9c0d-1e2f-4a3b-9c0d-1e2f3a4b5c6d",
            "channel": "email",
            "subject": "Alert: Critical Error in Production",
            "status": "sent",
            "sent_at": "2024-01-15T10:35:00Z"
        }
    ]
}
```

---

## **Webhook Integration**

### **Public Endpoint**
`POST /api/webhooks/{project_uuid}/{source_key}`

### **Sample Payloads**

### GitHub Push Event

```json
{
  "event_type": "push",
  "source": "github",
  "payload": {
    "ref": "refs/heads/main",
    "commits": [
      {
        "id": "abc123",
        "message": "Deploy hotfix for payment processing",
        "author": {
          "name": "Jane Dev",
          "email": "jane@example.com"
        },
        "timestamp": "2024-01-15T10:30:00Z"
      }
    ],
    "repository": {
      "full_name": "acme/payment-service"
    },
    "sender": {
      "login": "janedev",
      "email": "jane@example.com"
    }
  }
}
```

### Stripe Payment Failed

```json
{
  "event_type": "payment_intent.payment_failed",
  "source": "stripe",
  "payload": {
    "id": "pi_3abc123",
    "amount": 5000,
    "currency": "usd",
    "customer": {
      "id": "cus_xyz",
      "email": "customer@example.com"
    },
    "last_payment_error": {
      "code": "card_declined",
      "message": "Your card was declined."
    },
    "metadata": {
      "order_id": "ORD-12345"
    }
  }
}
```

### Generic Monitoring Alert

```json
{
  "event_type": "alert.triggered",
  "source": "monitoring",
  "payload": {
    "alert_id": "mon-789",
    "severity": "critical",
    "service": "api-gateway",
    "message": "Response time exceeded 5s threshold",
    "metric_value": 7.2,
    "threshold": 5.0,
    "triggered_at": "2024-01-15T10:30:00Z",
    "contact": {
      "email": "ops-team@example.com",
      "external_id": "ops-team"
    }
  }
}
```

---

## **Design Decisions**

1. **Fully Qualified Scoping**: Global scopes in traits use `table.column` to prevent ambiguous column errors during complex joins.
2. **Middleware Priority**: The `ResolveOrganization` middleware is prioritized over `SubstituteBindings` to ensure route model binding respects tenant boundaries.
3. **Legacy Integration**: The `AlertMetrics` module is integrated via `AppServiceProvider`, ensuring legacy logic coexists seamlessly with the modern pipeline.
4. **Unique Jobs**: `ProcessWebhookEvent` implements `ShouldBeUnique` based on payload hash to prevent race conditions during incident spikes.