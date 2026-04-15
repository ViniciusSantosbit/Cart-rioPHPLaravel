Cadastro de Cartórios — Desafio Técnico P24h

Sistema CRUD para cadastro de cartórios, desenvolvido em Laravel 11 com MySQL, seguindo o padrão MVC.

*Funcionalidades:

•Listagem paginada de cartórios
•Cadastro com validação completa
•Edição de registros existentes
•Remoção com soft delete (histórico preservado)
•Select de município populado do banco de dados (bônus)
•Máscara de CNPJ no frontend (IMask)

* Estrutura do Projeto
app/
├── Http/
│   ├── Controllers/
│   │   ├── CartorioController.php    # CRUD principal
│   │   └── MunicipioController.php   # Select bônus
│   └── Requests/
│       ├── StoreCartorioRequest.php
│       └── UpdateCartorioRequest.php
└── Models/
    ├── Cartorio.php
    ├── Municipio.php
    └── Estado.php

database/
├── migrations/
│   ├── ..._create_estados_table.php
│   ├── ..._create_municipios_table.php
│   └── ..._create_cartorios_table.php

└── seeders/
    ├── EstadoSeeder.php
    ├── MunicipioSeeder.php
    ├── CartorioSeeder.php
    └── DatabaseSeeder.php

resources/views/
├── layouts/app.blade.php
└── cartorios/
    ├── index.blade.php   # Listagem
    ├── create.blade.php  # Formulário de criação
    ├── edit.blade.php    # Formulário de edição
    ├── show.blade.php    # Detalhes
    └── _form.blade.php   # Partial reutilizável

routes/
└── web.php


* Requisitos
•Ferramenta	Versão mínima
•PHP	8.2+
•Composer	2.x
•MySQL	8.0+
•Node.js	18+ (opcional, para Vite)

* Instalação
1. Clonar o repositório:
    git clone https://github.com/seu-usuario/cartorios.git
    cd cartorios

2. Instalar dependências PHP:
   composer install

3. Configurar o ambiente:
    cp .env.example .env
    php artisan key:generate

(Edite o .env com suas credenciais MySQL:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cartorios_db
DB_USERNAME=root
DB_PASSWORD=sua_senha)

4. Criar o banco de dados:
     CREATE DATABASE cartorios_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

5. Rodar migrations e seeders:
    php artisan migrate --seed
   
6. (Opcional) Apenas o schema SQL puro:
    mysql -u root -p cartorios_db < database/schema.sql
   
7. Iniciar o servidor:
    php artisan serve


*Decisões técnicas
    •Laravel Resource Controller — aproveita as 7 rotas padrão com uma única linha no web.php
    •Form Requests — validação desacoplada do controller, mais limpo e testável
    •Soft Delete — cartórios removidos ficam no banco com deleted_at preenchido; o Eloquent os ignora automaticamente nas queries
    •Mutator de CNPJ — o model aplica a máscara automaticamente na persistência, independente do formato enviado
    •Partial _form.blade.php — evita duplicação entre create e edit
    •IMask — biblioteca leve para máscara de CNPJ no frontend sem dependência de jQuery plugins legados
    •Bootstrap 5 via CDN — sem necessidade de build step para o desafio
