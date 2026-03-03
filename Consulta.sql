CREATE TABLE `pessoa` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(50) NOT NULL COLLATE 'utf8mb4_general_ci',
    `email` VARCHAR(50) NOT NULL COLLATE 'utf8mb4_general_ci',
    `telefone` VARCHAR(20) NOT NULL COLLATE 'utf8mb4_general_ci',
    `createdAt` DATETIME NOT NULL DEFAULT current_timestamp(),
    `updatedAt` DATETIME NOT NULL,
    PRIMARY KEY (`id`) USING BTREE,
    INDEX `id` (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;
