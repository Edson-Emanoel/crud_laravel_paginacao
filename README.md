# 📝 Laravel CRUD de Notas

Projeto simples de CRUD (Create, Read, Update, Delete) desenvolvido com Laravel, MySQL e Bootstrap, com foco em aprendizado da arquitetura MVC, rotas resource e views com Blade.

## 🖼️ Como ficaram as telas

<div style="display: flex; gap: 12px; flex-wrap: wrap;">
  <img src="./public/allNotesPage.png" alt="All Notes Page" width="220" />
  <img src="./public/createPage.png" alt="Create Note Page" width="220" />
  <img src="./public/editPage.png" alt="Editing Note Page" width="220" />
  <img src="./public/viewingPage.png" alt="Details Note Page" width="220" />
</div>

## 🚀 Criação e configuração do projeto

### 1️⃣ Criar o projeto Laravel
laravel new laravel_crud

Durante a instalação, escolha:

- Atualizar versão? → no
- Starter kit → none
- Testes → Pest
- Git → no
- Banco de dados → MySQL
- Migrações agora? → no
- Seeders agora? → no

### 2️⃣ Executar as migrações
php artisan migrate

### 3️⃣ Instalar UI + Bootstrap
composer require laravel/ui<br>
php artisan ui bootstrap

### 4️⃣ Instalar dependências do front-end
npm install

## ▶️ Rodar o projeto
composer run dev

## 🧱 Criação da entidade (Model)

Criação do Model, Controller, Migration, Factory e Resource em um único comando:<br>
php artisan make:model Note -cmrR

## 🖼️ Criação das views (Notes)

php artisan make:view notes.create<br>
php artisan make:view notes.index<br>
php artisan make:view notes.edit<br>
php artisan make:view notes.show<br>
php artisan make:view notes.destroy


Layout base da aplicação:<br>
php artisan make:view layouts.app

## 🛣️ Configuração das rotas

Route::resource('notes', NoteController::class);

Esse comando cria automaticamente todas as rotas do CRUD:
index<br>
create<br>
store<br>
show<br>
edit<br>
update<br>
destroy

## 🧰 Comandos úteis

Listar todas as rotas da aplicação:
php artisan route:list

## 🛠️ Tecnologias utilizadas

- PHP 8+
- Laravel
- MySQL
- Blade
- Bootstrap
- Composer
- NPM