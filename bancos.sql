O primeiro CRUD 

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente VARCHAR(150) NOT NULL,
    cidade VARCHAR(100) NOT NULL UNIQUE,
    estado VARCHAR(50) NOT NULL,
);


O segubdo QUE EU FIZ 

CREATE TABLE fale_conosco (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    assunto VARCHAR(150) NOT NULL,
    mensagem TEXT NOT NULL,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
