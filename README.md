# 🚀 MotivAI — Générateur intelligent de lettres de motivation

MotivAI est une application web moderne permettant de générer des lettres de motivation professionnelles à partir d’une offre d’emploi et d’un CV.  
Le système utilise **Laravel 10**, **Tailwind CSS**, **MySQL**, et l’**API OpenAI** (GPT-4o / GPT-4o Mini).

---

## ✨ Fonctionnalités (MVP)

- Génération intelligente de lettres de motivation  
- Analyse automatique d’une offre d’emploi  
- Analyse du CV en texte brut  
- Suggestion de points forts et faiblesses  
- Génération de variantes  
- Export PDF  
- Historique des générations  

---

## 📦 Technologies utilisées

| Technologie | Rôle |
|------------|------|
| **Laravel 10** | Backend & API REST |
| **Tailwind CSS** | UI moderne |
| **MySQL** | Base de données |
| **OpenAI API (GPT-4o)** | Génération de texte |
| **GitHub** | Versioning |
| **Notion** | Gestion du projet (SCRUM) |

---

## 📁 Structure du projet

```text
motivai/
 ├─ app/
 │   ├─ Http/
 │   │    └─ Controllers/
 │   │         └─ API/
 │   ├─ Services/
 │   │    └─ AI/
 │   └─ Models/
 ├─ routes/
 │   ├─ web.php
 │   └─ api.php
 ├─ config/
 │   └─ services.php
 ├─ resources/
 │   ├─ views/
 │   └─ css/app.css
 ├─ public/
 ├─ composer.json
 ├─ package.json
 └─ README.md
