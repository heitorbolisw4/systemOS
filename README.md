# 🧰 Sistema de Ordens de Serviço (OS)
### Aplicação Web para Oficina Automecânica  
**PHP 8 + PDO + MySQL 8 + Docker + MVC simples**

Sistema voltado para oficinas que precisam registrar, listar e atualizar Ordens de Serviço (OS).  
A aplicação possui interface responsiva com estética automotiva (azul/escarlate) e roda inteiramente em containers Docker.

---

## 📸 Demonstração
> Adicione screenshots aqui (tela de listagem, formulário de OS e dashboard).

---

## 🚀 Tecnologias Utilizadas
- **PHP 8 + Apache** (container web)
- **PDO** para acesso seguro ao MySQL
- **MySQL 8**
- **phpMyAdmin** para inspeção do banco
- **Docker e Docker Compose**
- **HTML5 + CSS3 (Orbitron/Rajdhani)** com layout inspirado em painéis automotivos
- **Arquitetura MVC básica**

---

## 🧱 Estrutura de Pastas
```
.
├── docker-compose.yml
├── php
│   ├── Dockerfile
│   └── src
│       ├── index.php                 # Roteador simples (Controller)
│       ├── db.php                    # Conexão PDO
│       ├── models/
│       │   └── ordem_servico.php     # CRUD de ordens
│       ├── views/
│       │   ├── layout/
│       │   │   ├── header.php
│       │   │   └── footer.php
│       │   └── ordens/
│       │       ├── form.php
│       │       └── list.php
│       └── assets/
│           └── css/styles.css        # Estilos globais
└── README.md
```

---

## ⚙️ Como Executar
1. **Clone o repositório**
   ```bash
   git clone https://github.com/SEU_USUARIO/SEU_REPO.git
   cd SEU_REPO
   ```

2. **Crie o arquivo `.env` na raiz**
   ```
   DB_HOST=db
   DB_NAME=crud_db
   DB_USER=crud_user
   DB_PASS=crud_pass
   ```
   > Nunca versione o `.env`: contém credenciais do banco.

3. **Suba os containers**
   ```bash
    docker compose up --build
   ```

4. **Acesse os serviços**
   - Aplicação: [http://localhost:8080](http://localhost:8080)
   - phpMyAdmin: [http://localhost:8081](http://localhost:8081)
     - Servidor: `db`
     - Usuário: `crud_user`
     - Senha: `crud_pass`

---

## 🛠️ Funcionalidades
- Cadastro, edição e exclusão de OS
- Campos para cliente, veículo, relato, serviços, valor e observações
- Seleção de status (Aberta, Em andamento, Concluída)
- Listagem tabular com destaque visual e ações rápidas
- Validações básicas no back-end
- Interface responsiva com tipografia automotiva

---

## 🗃️ Banco de Dados
O container MySQL é iniciado com um banco vazio. Utilize o phpMyAdmin para criar a tabela de OS:
```sql
CREATE TABLE ordens_servico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente VARCHAR(120) NOT NULL,
    veiculo VARCHAR(120) NOT NULL,
    relato TEXT,
    servico TEXT,
    valor DECIMAL(10,2),
    status ENUM('Aberta','Em andamento','Concluída') DEFAULT 'Aberta',
    data_abertura DATE DEFAULT CURRENT_DATE,
    data_conclusao DATE NULL
);
```

---

## 📌 Próximos Passos
1. Autenticação básica para restringir o acesso.
2. Exportação de OS em PDF/CSV.
3. Campo de busca e filtros por status/data.
4. Migração para testes automatizados (PHPUnit) e CI simples.

---

## 🤝 Contribuição
Sinta-se livre para abrir issues, enviar sugestões e contribuir com pull requests.  
1. Faça um fork do repositório  
2. Crie uma branch (`git checkout -b feat/minha-feature`)  
3. Commit (`git commit -m 'feat: add minha feature'`)  
4. Push (`git push origin feat/minha-feature`)  
5. Abra um Pull Request

---

## 🧾 Licença
Defina aqui a licença desejada (MIT, Apache-2.0, etc.). Enquanto isso, considere o uso interno.

