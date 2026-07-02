# App Runner PHP

A PHP application deployed on [AWS App Runner](https://aws.amazon.com/apprunner/) using Apache httpd and PHP-FPM.

## Architecture

```
┌─────────────────────────────────────┐
│          AWS App Runner             │
│                                     │
│  ┌───────────┐     ┌────────────┐  │
│  │  Apache   │────▶│  PHP-FPM   │  │
│  │  httpd    │     │  (PHP 8.1) │  │
│  └───────────┘     └────────────┘  │
│        │                            │
│        ▼                            │
│  ┌───────────┐                      │
│  │  public/  │                      │
│  │  index.php│                      │
│  └───────────┘                      │
└─────────────────────────────────────┘
         ▲
         │ Port 8080
         │
    ┌────┴────┐
    │  Client │
    └─────────┘
```

## Prerequisites

- **AWS Account** with App Runner access
- **AWS CLI** v2 configured with appropriate credentials
- **PHP 8.1+** (for local development)
- **Composer** (for dependency management)
- **Docker** (optional, for local containerized development)

## Project Structure

```
app-runner-php/
├── .github/
│   └── workflows/
│       └── ci.yml              # GitHub Actions CI/CD pipeline
├── config/
│   └── vhost.conf              # Apache virtual host configuration
├── public/
│   └── index.php               # Application entry point
├── apprunner.yaml              # AWS App Runner service configuration
├── composer.json               # PHP dependency management
├── Dockerfile                  # Container build for local dev / alternative deploy
├── .dockerignore               # Docker build exclusions
├── .gitignore                  # Git exclusions
├── startup.sh                  # Process startup script (Apache + PHP-FPM)
└── README.md                   # This file
```

## Local Development

### Using PHP Built-in Server

```bash
composer install
php -S localhost:8080 -t public/
```

Then visit [http://localhost:8080](http://localhost:8080).

### Using Docker

```bash
docker build -t app-runner-php .
docker run -p 8080:8080 app-runner-php
```

Then visit [http://localhost:8080](http://localhost:8080).

## Deployment to AWS App Runner

### Option 1: Source-based Deployment (Recommended)

1. Push your code to a GitHub repository.
2. In the AWS Console, navigate to **App Runner** > **Create service**.
3. Select **Source code repository** and connect your GitHub account.
4. Choose this repository and branch.
5. App Runner will detect `apprunner.yaml` and configure the service automatically.

### Option 2: Using AWS CLI

```bash
aws apprunner create-service \
  --service-name app-runner-php \
  --source-configuration '{
    "AuthenticationConfiguration": {
      "ConnectionArn": "<YOUR_GITHUB_CONNECTION_ARN>"
    },
    "AutoDeploymentsEnabled": true,
    "CodeRepository": {
      "RepositoryUrl": "https://github.com/<your-username>/app-runner-php",
      "SourceCodeVersion": {
        "Type": "BRANCH",
        "Value": "main"
      },
      "CodeConfiguration": {
        "ConfigurationSource": "REPOSITORY"
      }
    }
  }'
```

### Option 3: Image-based Deployment

Build and push the Docker image to ECR, then deploy from the image:

```bash
# Build and tag
docker build -t app-runner-php .

# Push to ECR
aws ecr get-login-password --region <region> | docker login --username AWS --password-stdin <account-id>.dkr.ecr.<region>.amazonaws.com
docker tag app-runner-php:latest <account-id>.dkr.ecr.<region>.amazonaws.com/app-runner-php:latest
docker push <account-id>.dkr.ecr.<region>.amazonaws.com/app-runner-php:latest
```

## Configuration

### App Runner (`apprunner.yaml`)

| Setting | Value | Description |
|---------|-------|-------------|
| `runtime` | `php81` | PHP 8.1 managed runtime |
| `port` | `8080` | Application listening port |
| `env` | `APP_PORT` | Environment variable for port |

### Environment Variables

| Variable | Default | Description |
|----------|---------|-------------|
| `APP_PORT` | `8080` | Port the application listens on |

## Health Check

The application responds on the root path `/` which can be used as a health check endpoint for App Runner.

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/my-feature`)
3. Commit your changes (`git commit -am 'Add my feature'`)
4. Push to the branch (`git push origin feature/my-feature`)
5. Open a Pull Request

## License

This project is provided as-is for demonstration purposes.
