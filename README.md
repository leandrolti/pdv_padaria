## 🛡️ Auditoria de Sistemas, Segurança e Quality Assurance (QA)

![Status da Auditoria](https://img.shields.io/badge/Auditoria_ISO_3001-Conforme_com_Ressalvas_/_Aprovado-15803d?style=for-the-badge&logo=shield&logoColor=white)
![Padrão de Testes](https://img.shields.io/badge/QA_IEEE_829-Validado-2563eb?style=for-the-badge&logo=checkmarx&logoColor=white)
![Stack Auditada](https://img.shields.io/badge/Stack-PHP_+_MySQL-0f172a?style=for-the-badge&logo=php&logoColor=white)

Este projeto passou por um processo independente de **Auditoria de Sistemas e Engenharia de Qualidade (QA)** realizado no âmbito da disciplina de *Teste e Auditoria de Sistemas* (Centro Universitário Ateneu — UniAteneu), aplicando diretrizes das normas **ISO 3001**, **ISO/IEC 27001** e **IEEE 829**.

---

### 📋 Resumo Executivo da Auditoria

| Parâmetro | Detalhamento |
| :--- | :--- |
| **Squad Desenvolvedora** | *[Nomes dos Integrantes Desenvolvedores]* |
| **Squad Auditora Independente** | *[Nomes dos Integrantes Auditores]* |
| **Data da Auditoria** | *[MM/2026]* |
| **Parecer Técnico (ISO 3001)** | ✅ **Conforme** *(ou Conforme com Ressalvas / Remediado)* |

---

### 🔍 Escopo Técnico Validado (Sprints 1 a 4)

#### 1. Gestão de Riscos e Classificação da Informação (ISO/IEC 27001)
* Mapeamento e classificação dos ativos do banco de dados **MySQL** (*Pública, Interna, Confidencial e Secreta*).
* Análise de ameaças sobre a **Tríade CID+** (*Confidencialidade, Integridade, Disponibilidade, Autenticidade e Não-Repúdio*) com cálculo de **Matriz Probabilidade × Impacto**.

#### 2. Conformidade de Código e Ciclo PDCA (ISO 3001)
* **Proteção contra SQL Injection:** Migração e validação de consultas utilizando *Prepared Statements* (`PDO` / `MySQLi`).
* **Controle de Acesso e Sessões:** Proteção de rotas restritas com verificação de sessão ativa (`$_SESSION`) e isolamento de privilégios.
* **Proteção de Credenciais e Logs:** Ocultação de erros nativos em produção (`display_errors = Off`) e isolamento das credenciais de conexão.

#### 3. Engenharia de Testes e Cobertura Lógica (IEEE 829)
* **Testes Caixa-Preta:** Validação de regras de negócio por *Partição de Equivalência*, *Análise de Valor Limite* e sanitização contra *XSS*.
* **Testes Caixa-Branca:** Extração de **Grafo de Programa**, cálculo de *Complexidade Ciclomática* e cobertura de caminhos lógicos independentes nos módulos críticos em PHP.
* **Bug Bash Cruzado:** Registro e remediação de defeitos catalogados via *Defect Log* formal.

#### 4. Auditoria Criptográfica e Integridade
* **Hashing Seguro de Senhas:** Substituição de algoritmos legados/texto plano por `password_hash()` (*Bcrypt / Argon2id* com *Salt* dinâmico) e `password_verify()`.
* **Integridade de Dados:** Verificação de integridade transacional e hashing `SHA-256` / `HMAC` em operações sensíveis.
* **Hardening de Sessão:** Regeneração de identificador de sessão (`session_regenerate_id(true)`) após autenticação.

---

### 🛠️ Principais Melhorias Implementadas Pós-Auditoria (Etapa *Act* — PDCA)

* [x] Refatoração das queries críticas para `PDO::prepare()` eliminando vetores de injeção SQL.
* [x] Implementação de hash criptográfico forte (`PASSWORD_DEFAULT`) para armazenamento de senhas.
* [x] Bloqueio de acesso direto via URL em páginas administrativas sem sessão autenticada.
* [x] Sanitização de entradas de usuário (`htmlspecialchars`) prevenindo *Cross-Site Scripting (XSS)*.

---

> *Auditoria acadêmica supervisionada pelo Prof. Esp. Leandro Costa — Curso de Análise e Desenvolvimento de Sistemas (UniAteneu).*
