# API REST de Estudantes – Laravel

API REST para cadastro de estudantes, desenvolvida em **Laravel 11** com banco **MySQL**. Acompanha o material passo a passo em PDF (`API – REST – LARAVEL.pdf` e Parte 2).

![Laravel](https://img.shields.io/badge/Laravel%2011-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)

## 🔗 Endpoints

| Método | Rota | Ação |
|---|---|---|
| POST | `/api/estudante` | Cadastra um estudante |
| GET | `/api/estudante/{id}` | Busca um estudante |
| PUT | `/api/estudante/{id}` | Atualiza um estudante |
| DELETE | `/api/estudante/{id}` | Exclui um estudante |

Controller: `app/Http/Controllers/CadastroController.php` · Model: `app/Models/Student.php`.

## ▶️ Como executar

```bash
cd "API REST/api-projeto"
composer install
cp .env.example .env
php artisan key:generate
# configure DB_DATABASE no .env e importe escola.sql (ou rode php artisan migrate)
php artisan serve
```

Teste as rotas pelo Postman ou Insomnia em `http://127.0.0.1:8000/api/estudante`.

## 👤 Autor

**Eduardo Felipe da Silva** – estudante de Análise e Desenvolvimento de Sistemas na Fatec Ferraz de Vasconcelos.
[LinkedIn](https://www.linkedin.com/in/eduardo-felipe-da-silva-471172286) · [GitHub](https://github.com/EduardoFelipeSilva)
