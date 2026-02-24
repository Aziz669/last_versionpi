# API REST - Salle de sport

## APIs externes intégrées

### 1. Open-Meteo (météo)

- **Source :** https://open-meteo.com (gratuit, sans clé API)
- **Usage :** Widget météo dans la barre de navigation

## Endpoints de l'application

### API Météo

| Méthode | URL | Description |
|---------|-----|-------------|
| GET | `/api/meteo` | Météo actuelle (température, description, vent) |

**Exemple de réponse :**
```json
{
  "temp": 15.2,
  "code": 1,
  "description": "Partiellement nuageux",
  "vent": 12.5
}
```

### API Posts

| Méthode | URL | Description |
|---------|-----|-------------|
| GET | `/api/posts` | Liste des posts actifs (paginée) |
| GET | `/api/posts/{id}` | Détail d'un post |

**Paramètres de pagination (GET /api/posts) :**
- `page` (défaut: 1)
- `limit` (défaut: 10, max: 50)

**Exemple de réponse (liste) :**
```json
{
  "total": 5,
  "page": 1,
  "limit": 10,
  "items": [
    {
      "id": 1,
      "titre": "Offre -20%",
      "contenu": "Profitez de...",
      "datePublication": "2025-02-13T10:00:00+00:00",
      "auteur": { "id": 1, "nom": "Jean Martin" },
      "likes": 3,
      "dislikes": 0,
      "imageUrl": "http://127.0.0.1:8000/images/posts/xxx.jpg"
    }
  ]
}
```

## Configuration

### Coordonnées météo (Open-Meteo)

Dans `.env` :
```
OPENMETEO_LATITUDE=48.8566
OPENMETEO_LONGITUDE=2.3522
```

Par défaut : Paris (France).
