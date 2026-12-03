# Web Security Lab — Docker-based Practical Work

A Docker-based PHP/MySQL lab for studying web security vulnerabilities and their mitigations: Cross-Site Request Forgery (CSRF) and session fixation.

## Requirements
- Docker Engine
- Docker Compose plugin

## Start the lab
```bash
git clone https://github.com/Mister0ero/Web-Security-Lab-Docker-based-practical-work.git
cd Web-Security-Lab-Docker-based-practical-work
docker compose up --build -d
```

## Services
- Vulnerable PHP application: http://localhost:8080
- Attacker simulation: http://localhost:8081
- phpMyAdmin (optional): http://localhost:8082

## Scope
Use this environment only on your own machine and for authorized educational testing. The vulnerable examples are intentionally insecure; do not deploy them to a public or production environment.

See the lab instructions in the original project README and compare vulnerable and secured implementations.
