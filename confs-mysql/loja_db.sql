/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;

DROP TABLE IF EXISTS `Pedido`;
DROP TABLE IF EXISTS `Produto`;

CREATE TABLE `Produto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `valor_produto` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Produto` (`id`, `nome`, `valor_produto`) VALUES
(1, 'Coxinha de Frango com Catupiry', 6.50),
(2, 'Pastel Assado de Carne', 6.00),
(3, 'Enroladinho de Salsicha', 5.50),
(4, 'Suco Natural de Acerola (300ml)', 4.50),
(5, 'Refrigerante Lata (350ml)', 5.00),
(6, 'Café com Leite (200ml)', 3.50),
(7, 'Fatia de Bolo de Chocolate', 6.00),
(8, 'Prato Feito (Arroz, Feijão, Frango e Salada)', 14.00);

CREATE TABLE `Pedido` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `data_pedido` date NOT NULL,
  `quantidade` int(11) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pedido_produto` (`produto_id`),
  CONSTRAINT `fk_pedido_produto` FOREIGN KEY (`produto_id`) REFERENCES `Produto` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Pedido` (`id`, `nome`, `produto_id`, `data_pedido`, `quantidade`, `valor_total`) VALUES
(1, 'Lanche Intervalo - Turma InfoWeb', 1, '2026-12-10', 10, 65.00),
(2, 'Pedido Balcão - Sucos', 4, '2026-12-10', 5, 22.50),
(3, 'Almoço Estudantil', 8, '2026-12-11', 2, 28.00),
(4, 'Café da Manhã Professores', 6, '2026-12-11', 4, 14.00);

/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;