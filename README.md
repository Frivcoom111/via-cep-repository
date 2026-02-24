# 🔎 Buscador de CEP ViaCEP

Uma aplicação web simples e intuitiva para consultar endereços no Brasil através do CEP utilizando a API pública do ViaCEP.

## 📋 Descrição

Este projeto permite que usuários pesquisem endereços brasileiros digitando apenas o CEP (Código de Endereçamento Postal) de 8 dígitos. A aplicação integra-se com a API do ViaCEP para retornar informações detalhadas sobre o logradouro, bairro, localidade e estado do endereço.

## ✨ Funcionalidades

- ✅ Busca de endereços por CEP
- ✅ Exibição formatada dos resultados (Logradouro, Bairro, Localidade, UF)
- ✅ Validação de CEPs inexistentes
- ✅ Interface responsiva e moderna
- ✅ Integração com API ViaCEP em tempo real

## 🛠️ Tecnologias Utilizadas

- **PHP**: Linguagem de servidor para processar requisições
- **HTML5**: Estrutura da página
- **CSS3**: Estilização com Poppins Web Font
- **Bootstrap 5**: Framework CSS para responsividade
- **API ViaCEP**: Serviço de consulta de CEPs brasileiros
- **JavaScript**: Interatividade (Bootstrap JS)

## 📁 Estrutura do Projeto

```
ViaCep/
├── index.php          # Arquivo principal da aplicação
├── style.css          # Estilos customizados
├── README.md          # Documentação do projeto
└── assets/
    └── ViaCep.png     # Imagens do projeto
```

## 🚀 Como Usar

### Requisitos
- PHP 7.0 ou superior
- Servidor web (Apache, Nginx, etc.)
- Conexão com internet (para acessar API ViaCEP)

### Instalação

1. Baixe ou clone o projeto na pasta raiz do seu servidor:
   ```bash
   git clone https://github.com/seu-usuario/ViaCep.git
   ```

2. Coloque os arquivos em uma pasta acessível pelo seu servidor web (ex: `htdocs` no XAMPP)

3. Acesse através do navegador:
   ```
   http://localhost/ViaCep/
   ```

### Uso

1. Abra a aplicação no navegador
2. Digite um CEP válido (apenas números) no campo de entrada
3. Clique no botão "Buscar Endereço"
4. Os resultados aparecerão em uma tabela com os seguintes dados:
   - **CEP**: Código formatado (ex: 87525-000)
   - **Logradouro**: Rua, avenida, etc.
   - **Bairro**: Bairro do endereço
   - **Localidade**: Cidade
   - **UF**: Estado (sigla)

### Exemplos de CEPs para Testar

- `01001000` - São Paulo, SP
- `87525000` - Ivaté, PR
- `20040020` - Rio de Janeiro, RJ

## 📋 Detalhes Técnicos

### Fluxo da Aplicação

1. O usuário submete um CEP via formulário GET
2. PHP captura o CEP e valida se não está vazio
3. Faz uma requisição à API ViaCEP: `https://viacep.com.br/ws/{CEP}/json/`
4. Decodifica a resposta JSON
5. Exibe o resultado em uma tabela ou mensagem de erro

### Tratamento de Erros

- Se o CEP não for encontrado, a API retorna um objeto com a propriedade `erro`
- A aplicação detecta isso e exibe uma mensagem de alerta amigável

## 🎨 Design

- Interface centrada e responsiva
- Cores azuis como destaque (Bootstrap Primary)
- Ícones visuais para melhor UX
- Sombras suaves nos cards para profundidade
- Fonte moderna (Poppins) do Google Fonts

## 📞 Suporte API

A aplicação utiliza a API ViaCEP que é:
- Totalmente pública e gratuita
- Sem necessidade de autenticação
- Rápida e confiável
- Documentação: https://viacep.com.br/

## 📝 Licença

Este projeto é de código aberto e pode ser usado livremente.

## 👨‍💻 Autor

Desenvolvido como uma ferramenta auxiliar para consultas de CEP no Brasil.

---

**Última atualização**: Fevereiro de 2026
