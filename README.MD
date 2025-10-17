# Rodando o projeto

Este projeto utiliza o Docker Compose para criar um ambiente de desenvolvimento 
completo, incluindo o servidor web (Nginx), o interpretador PHP (PHP-FPM) e o 
banco de dados (MySQL).

Primeiramente, garanta que o `entrypoint.sh` tenha permissão de execução:

```bash
chmod +x docker/entrypoint.sh
```

Após isso, podemos subir o ambiente, com o comando:

```bash
docker compose up -d --build
```

Para acessar a aplicação, abra seu navegador em: 
[`http://localhost:8080`](http://localhost:8080).

Para inserir dados de teste, execute o comando:

```bash
docker compose exec php bin/console doctrine:fixtures:load --no-interaction
```

Para parar o ambiente, rode o comando:

```bash
docker compose down
```
