# PHP Validation - CRUD de Clientes com API REST

Este projeto implementa uma aplicação **Full Stack** com o framework **Laravel** e um banco de dados relacional (MySQL ou Postgres) para o cadastro de clientes. Além do CRUD, a aplicação também oferece funcionalidades como autenticação de usuários, filtragem e ordenação de registros, validação de formulários e exclusão em massa.

## Funcionalidades

### 1. **CRUD de Clientes**
- **Criar Cliente:** Permite o cadastro de novos clientes, com validação de campos obrigatórios e senha confirmada.
- **Editar Cliente:** Permite editar os dados de um cliente existente.
- **Excluir Cliente:** Exclusão de clientes individualmente ou em massa (soft delete).
- **Listar Clientes:** Listagem de clientes com paginação e filtragem (por nome e email).
- **Validação:** Todos os campos obrigatórios são validados, incluindo email único e senha confirmada.
- **Status Ativo/Inativo:** Permite ativar ou desativar clientes para controle de acesso.

### 2. **Autenticação de Usuário**
- **Login e Logout:** Implementação de autenticação para clientes com verificação de email e senha.
- **Verificação de Conta Ativa:** Cliente precisa estar com a conta ativa para realizar o login.
- **Tokens de Autenticação:** Utilização de **Sanctum** para autenticação via token, permitindo o login sem manter a sessão.

### 3. **API REST**
- **Rotas RESTful:** A aplicação expõe uma API para todos os CRUDs listados, permitindo interações via HTTP com formato **JSON**.
- **Login/Logout via API:** O login e logout também podem ser realizados via API, retornando um **token** para autenticação.

### 4. **Deleção em Massa**
- **Deleção Individual:** Exclui clientes individualmente com confirmação via modal.
- **Deleção em Massa:** Permite a exclusão de múltiplos clientes de uma vez, sem a necessidade de seleção individual.

### 5. **Alteração de Itens por Página**
- O usuário pode escolher a quantidade de itens exibidos por página na listagem de clientes.

### 6. **Testes Unitários**
- **Testes de CRUD:** Testes automatizados para validar criação, edição e exclusão de clientes.
- **Testes de API:** Validação das rotas da API para garantir que os dados estejam sendo manipulados corretamente.
- **Testes de Autenticação:** Testes para garantir que o login e logout funcionem como esperado.

## Tecnologias Utilizadas

- **Laravel:** Framework PHP para desenvolvimento de APIs e aplicação web.
- **MySQL/Postgres:** Banco de dados relacional para persistência de dados.
- **Docker:** Ambiente de desenvolvimento configurado para facilitar o setup do projeto.
- **Sanctum:** Utilizado para autenticação via token.
- **JavaScript e AJAX:** Para funcionalidades de busca e deleção dinâmica no frontend.
- **Bootstrap:** Framework CSS para estruturação e design da interface.
- **Postman:** Usado para testar as APIs e interações com a aplicação.

## Instalação e Execução

1. **Clonar o Repositório**
    ```bash
    git clone https://github.com/seu-usuario/php-validation.git
    cd php-validation
    ```

2. **Configuração do Ambiente Docker**

   O projeto utiliza o **Docker** para facilitar o ambiente de desenvolvimento. Para rodar o projeto no seu ambiente local, use o seguinte comando:

    ```bash
    ./vendor/bin/sail up
    ```

   Isso iniciará os containers necessários para o funcionamento da aplicação.

3. **Configuração do Banco de Dados**

   Crie o banco de dados no MySQL/Postgres de sua escolha e atualize o arquivo `.env` com as credenciais corretas.

4. **Rodando as Migrations**

   Após a configuração do banco de dados, execute as migrations para criar as tabelas necessárias:

    ```bash
    ./vendor/bin/sail artisan migrate
    ```

5. **Seeding do Banco de Dados (Opcional)**

   Para popular o banco de dados com alguns dados de exemplo, use o comando:

    ```bash
    ./vendor/bin/sail artisan db:seed
    ```

6. **Acessando a Aplicação**

   Após iniciar os containers e rodar as migrations, a aplicação estará disponível em:

    ```
    http://localhost
    ```

7. **Testando a API no Postman**

   Acesse as coleções do **Postman** para testar as APIs. O arquivo de coleção está disponível no diretório `Postman` deste projeto.

   **Coleções Disponíveis:**
  - `login.json`: Utilizada para testar o processo de login e logout via API.
  - `client-api-collection.json`: Coleção com todas as rotas para o CRUD de clientes, permitindo testes completos do sistema de gestão de clientes.

   Para realizar as requisições via **Postman**, basta importar os arquivos de coleção mencionados.

## Testes

1. **Executando Testes**

   Para rodar os testes unitários e de integração:

    ```bash
    ./vendor/bin/sail test
    ```

2. **Testes Implementados**

  - CRUD de Clientes
  - Autenticação de Usuários
  - Deleção em Massa
  - Testes de API (Criar, Editar, Excluir e Listar Clientes)
  - Testes de Login e Logout

## Considerações Finais

Este projeto foi desenvolvido com as melhores práticas de programação, utilizando **Laravel** para estruturar a aplicação e garantir uma experiência de usuário fluida e eficiente. A API foi construída de maneira RESTful para garantir que a aplicação possa ser facilmente integrada com outras plataformas.

---

Se precisar de algo mais, estou à disposição para ajudar!
