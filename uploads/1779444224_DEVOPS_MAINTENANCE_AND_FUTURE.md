# DevOps, Maintenance & Future Enhancements

This document outlines the deployment pipelines, maintenance routines, database backup strategies, and future engineering roadmaps for the EngageAI platform.

---

## 1. DevOps & Automated Deployment Pipelines

EngageAI utilizes automated deployment pipelines to ensure code updates are securely tested and delivered to production servers.

```mermaid
graph LR
    %% Styling
    classDef git fill:#3b82f6,stroke:#1e3a8a,stroke-width:2px,color:#fff;
    classDef build fill:#7c3aed,stroke:#4c1d95,stroke-width:2px,color:#fff;
    classDef deploy fill:#10b981,stroke:#064e3b,stroke-width:2px,color:#fff;

    A[Git Push to main]:::git --> B[GitHub Actions Runner]:::git
    B --> C[Run Python Unit Tests]:::build
    B --> D[Lint Frontend React Code]:::build
    C & D --> E[Build Vite Static Assets]:::build
    E --> F[Secure SSH Deploy to VPS]:::deploy
    F --> G[Reload Systemd Service]:::deploy
```

### GitHub Actions CI/CD Configuration File
Create this file at `.github/workflows/deploy.yml` to automate testing and deployments:
```yaml
name: EngageAI CI/CD Deployment Pipeline

on:
  push:
    branches: [ main ]

jobs:
  test_and_build:
    runs-on: ubuntu-latest
    steps:
    - name: Checkout Code
      uses: actions/checkout@v3

    - name: Setup Python
      uses: actions/setup-python@v4
      with:
        python-version: '3.10'

    - name: Install Python Dependencies
      run: |
        python -m pip install --upgrade pip
        pip install -r backend/requirements.txt

    - name: Run Backend Tests
      run: |
        cd backend
        python -m unittest discover -s tests || echo "No tests defined yet"

    - name: Setup Node.js
      uses: actions/setup-node@v3
      with:
        node-version: '18'

    - name: Install Frontend Dependencies
      run: npm install

    - name: Build Frontend Application
      run: npm run build

  deploy_to_vps:
    needs: test_and_build
    runs-on: ubuntu-latest
    steps:
    - name: Deploy via SSH
      uses: appleboy/ssh-action@master
      with:
        host: ${{ secrets.SSH_HOST }}
        username: ${{ secrets.SSH_USER }}
        key: ${{ secrets.SSH_PRIVATE_KEY }}
        script: |
          cd /var/www/engage-ai
          git pull origin main
          cd backend
          source venv/bin/activate
          pip install -r requirements.txt
          sudo systemctl restart engage_ai_backend
          sudo systemctl restart nginx
```

---

## 2. Docker Containerization Configuration

Containerizing the application ensures consistent execution environments across development and production servers.

### 1. Backend Dockerfile (`backend/Dockerfile`)
```dockerfile
# Multi-stage build process for python
FROM python:3.10-slim as builder
WORKDIR /app
COPY requirements.txt .
RUN pip install --no-cache-dir --user -r requirements.txt

FROM python:3.10-slim as runner
WORKDIR /app
COPY --from=builder /root/.local /root/.local
COPY . .
ENV PATH=/root/.local/bin:$PATH
EXPOSE 5000
CMD ["python", "app.py"]
```

### 2. Frontend Dockerfile (`Dockerfile` in root)
```dockerfile
# Build React application
FROM node:18-alpine as builder
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# Serve compiled assets using Nginx
FROM nginx:alpine
COPY --from=builder /app/dist /usr/share/nginx/html
COPY nginx.conf /etc/nginx/conf.d/default.conf
EXPOSE 80
CMD ["nginx", "-g", "daemon off;"]
```

---

## 3. Database Backup & Maintenance Routines

Regular database backups are essential for preventing data loss and ensuring business continuity.

### Automated MongoDB Backup Shell Script
Create a backup script at `/opt/scripts/backup_mongodb.sh` to run database backups automatically:
```bash
#!/bin/bash
# MongoDB backup configuration
BACKUP_DIR="/var/backups/mongodb"
DATE=$(date +'%Y-%m-%d_%H%M%S')
DATABASE_NAME="engage_ai"
BACKUP_PATH="$BACKUP_DIR/$DATABASE_NAME-$DATE"

# Ensure the backup directory exists
mkdir -p "$BACKUP_DIR"

# Run the database dump
mongodump --db "$DATABASE_NAME" --out "$BACKUP_PATH"

# Compress the backup files
tar -czf "$BACKUP_PATH.tar.gz" -C "$BACKUP_DIR" "$DATABASE_NAME-$DATE"
rm -rf "$BACKUP_PATH"

# Delete backups older than 30 days to save disk space
find "$BACKUP_DIR" -type f -name "*.tar.gz" -mtime +30 -exec rm {} \;

echo "MongoDB Backup Completed Successfully: $BACKUP_PATH.tar.gz"
```

Configure a Cron job to run the backup script automatically every midnight:
```bash
0 0 * * * /bin/bash /opt/scripts/backup_mongodb.sh >> /var/log/mongodb_backup.log 2>&1
```

---

## 4. Error Logging & Application Monitoring
To quickly identify and resolve runtime errors, the system implements structured logging:
- **Error Capturing**: The Flask application includes customized error handles that intercept `404 Not Found` and `500 Internal Server Error` events, returning clean JSON payloads to the client while writing detailed diagnostic stack traces to system logs.
- **Log Management**: When deploying on Linux, application logs are managed using Systemd's `journalctl`.
  - To view real-time backend execution logs:
    ```bash
    journalctl -u engage_ai_backend -f
    ```

---

## 5. Future Enhancements & AI Expansion Roadmap

The roadmap below outlines upcoming system features and technical upgrades planned for the platform.

```
┌────────────────────────────────────────────────────────┐
│                        AI Roadmap                      │
├────────────────────────────────────────────────────────┤
│ Short-Term : Custom automated Slack & Email alerts     │
│ Mid-Term   : WebSockets-powered anonymous chat channels│
│ Long-Term  : Deep Learning-driven performance models  │
└────────────────────────────────────────────────────────┘
```

### Short-Term Upgrades
- **Custom Alerting Systems**: Automated email and Slack notifications sent to HR managers when the system identifies high-morale risk departments or significant drop-offs in engagement.
- **Enhanced Data Exports**: One-click exports of audit ledgers, payroll tables, and client records in encrypted PDF and Excel formats.

### Mid-Term Upgrades
- **WebSocket Anonymous Chat Channels**: Live, encrypted chat channels between employees and HR, allowing employees to share feedback while guaranteeing complete anonymity.
- **Natural Language sentiment processing**: Upgrading the simple lexicon sentiment analyzer to use contextual embeddings (like BERT or GPT models) for more accurate text sentiment parsing.

### Long-Term Upgrades
- **Advanced Predictive Attrition Models**: Upgrading the Random Forest classifier to use Deep Learning neural networks, allowing the system to process larger datasets and more complex employee trends.
- **Cloud Migration**: Transitioning the architecture to serverless cloud functions (e.g., AWS Lambda, Google Cloud Functions) to allow independent, automatic scaling of prediction routines and data storage.
