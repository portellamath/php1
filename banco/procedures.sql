DELIMITER $$

CREATE PROCEDURE sp_listar_clientes()
BEGIN
    SELECT 
        id,
        nome,
        email
    FROM clientes
    ORDER BY nome;
END $$

CREATE PROCEDURE sp_listar_fornecedores()
BEGIN
    SELECT 
        id,
        nome,
        cidade
    FROM fornecedores
    ORDER BY nome;
END $$

DELIMITER ;