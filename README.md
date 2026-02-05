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
| user3 | 123456 | 21c4413e728f84b6875672054f153795d285298aee24354ac24753260d319dae | ROOT |
| user4 | 123456 | 511d11d309f78c70b1e2ca79e6d271923f2b87be720dc9f27dab46430bc4ce05 | ROOT |
| user5 | 123456 | 4c5a076dcc5e1ee9d2b409e5dc9acd804b287d7fbfcf657b68589b7d9bb44a3e | ROOT |
| user6 | 123456 | b034d8e8d7c6da4e1f0899a4a81927d5b92c8d9bad98b81ac4ab16a11cba59d4 | USER |
| user7 | 123456 | f19670e7c66389024ddf3eba1c6e12ae7a246aa8f0ee2572d154e1cf875e462d | USER |
| user8 | 123456 | 76891499da1eb3201e21e1c9edde43465ef6def3463ab754c33997425ca458f9 | USER |

## Endpoints

### 1. Generate token

#### POST `/v1/api/token`

**Request:**
```json
{
    "login": "user3",
    "password": "123456"
}
```

**Response (200):**
```json
{
    "token": "21c4413e728f84b6875672054f153795d285298aee24354ac24753260d319dae",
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

