## Installation

1. **Run the docker**
```bash
docker compose up
```
2. **Run symfony server**
```bash
symfony serve
```

3. **Run migrations**
```bash
symfony console doctrine:migrations:migrate
```

4. **Import DB dump or run the follow command**
```bash
symfony console doctrine:fixtures:load
```

## API
### Base URL
```
http://localhost:8000/v1/api/users
```

### Authentication

The API uses Bearer token authentication:

```bash
Authorization: Bearer <token>
```
## Test data

| Login | Password | Token                                                            | Role |
|-------|--------|------------------------------------------------------------------|------|
| user3 | 123456 | 2b283555a38c628b9050e767b1818982139492511e7dda64db940bf75685dc3b | ROOT |
| user4 | 123456 | 3269f2a65010189c07d7d6e5a370835918849ed1eae0bedbfa8c1a17332e6bf4 | ROOT |
| user5 | 123456 | 228e51ea2bcd617e84300dc19c0bab619e36596a65863ee0517f3e2ef31b5f03 | ROOT |
| user6 | 123456 | 193379064668751eabe536829c431835b5977aa96c671b91f7c4d4f922302088 | USER |
| user7 | 123456 | eed39963c7b28275a144104881b49a5c401a6964f5fd5e2c437e1cd515dda8ca | USER |
| user8 | 123456 | 9cb51dccf41d9275125f1e8b4b3cb2506aa007c6f6b773d1b8883fedc709ff2c | USER |

## Endpoints

### 1. Generate token

#### POST `/v1/api/token`

**Request:**
```json
{
    "login": "user1",
    "password": "123456"
}
```

**Response (200):**
```json
{
    "token": "ddf829669793bb5e01932bba568b8a2eb104a0151f57fdfc6f3c3bf1462a2723",
    "expired_at": 1772721708
}
```

### 2.Get user data

#### GET `/v1/api/users/1`

**Headers:**
```
Authorization: Bearer ddf829669793bb5e01932bba568b8a2eb104a0151f57fdfc6f3c3bf1462a2723
```

**Response (200):**
```json
{
  "login": "user1",
  "phone": "73213258",
  "pass": "$2y$13$RTwMxoUSzMQsEPJAmbbfNe.ihOBPetcIK1OlZwjWyoB0BYiX7PFdW"
}
```

