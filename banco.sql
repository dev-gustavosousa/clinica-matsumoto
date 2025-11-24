-- MySQL Script para Clínica Médica
-- Adaptado para projeto universitário

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema clinica
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `clinica` DEFAULT CHARACTER SET utf8 ;
USE `clinica`;

-- -----------------------------------------------------
-- Tabela PACIENTE
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `clinica`.`paciente` (
  `id_paciente` INT NOT NULL AUTO_INCREMENT,
  `nome_paciente` VARCHAR(100) NOT NULL,
  `cpf_paciente` CHAR(11) NULL,
  `telefone_paciente` VARCHAR(20) NULL,
  `email_paciente` VARCHAR(100) NULL,
  `endereco_paciente` VARCHAR(150) NULL,
  `dt_nasc_paciente` DATE NULL,
  PRIMARY KEY (`id_paciente`)
) ENGINE = InnoDB;

-- -----------------------------------------------------
-- Tabela FUNCIONARIO (médicos, enfermeiros, recepcionistas)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `clinica`.`funcionario` (
  `id_funcionario` INT NOT NULL AUTO_INCREMENT,
  `nome_funcionario` VARCHAR(100) NOT NULL,
  `cargo_funcionario` VARCHAR(50) NOT NULL,  -- exemplo: Médico, Enfermeiro, Recepcionista
  `telefone_funcionario` VARCHAR(20) NULL,
  `email_funcionario` VARCHAR(100) NULL,
  PRIMARY KEY (`id_funcionario`)
) ENGINE = InnoDB;

-- -----------------------------------------------------
-- Tabela ESPECIALIDADE MÉDICA
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `clinica`.`especialidade` (
  `id_especialidade` INT NOT NULL AUTO_INCREMENT,
  `nome_especialidade` VARCHAR(100) NOT NULL,   -- Cardiologia, Pediatria, Ortopedia...
  PRIMARY KEY (`id_especialidade`)
) ENGINE = InnoDB;

-- -----------------------------------------------------
-- Tabela MÉDICO (relaciona funcionário com especialidade)
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `clinica`.`medico` (
  `id_medico` INT NOT NULL AUTO_INCREMENT,
  `crm` VARCHAR(20) NOT NULL,
  `id_funcionario` INT NOT NULL,
  `id_especialidade` INT NOT NULL,
  PRIMARY KEY (`id_medico`),
  INDEX `fk_medico_funcionario_idx` (`id_funcionario`),
  INDEX `fk_medico_especialidade_idx` (`id_especialidade`),
  CONSTRAINT `fk_medico_funcionario`
    FOREIGN KEY (`id_funcionario`)
    REFERENCES `clinica`.`funcionario` (`id_funcionario`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_medico_especialidade`
    FOREIGN KEY (`id_especialidade`)
    REFERENCES `clinica`.`especialidade` (`id_especialidade`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION
) ENGINE = InnoDB;

-- -----------------------------------------------------
-- Tabela CONSULTA MÉDICA
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `clinica`.`consulta` (
  `id_consulta` INT NOT NULL AUTO_INCREMENT,
  `data_consulta` DATETIME NOT NULL,
  `valor_consulta` DECIMAL(10,2) NULL,
  `paciente_id_paciente` INT NOT NULL,
  `medico_id_medico` INT NOT NULL,
  PRIMARY KEY (`id_consulta`),
  INDEX `fk_consulta_paciente_idx` (`paciente_id_paciente`),
  INDEX `fk_consulta_medico_idx` (`medico_id_medico`),
  CONSTRAINT `fk_consulta_paciente`
    FOREIGN KEY (`paciente_id_paciente`)
    REFERENCES `clinica`.`paciente` (`id_paciente`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_consulta_medico`
    FOREIGN KEY (`medico_id_medico`)
    REFERENCES `clinica`.`medico` (`id_medico`)
    ON DELETE CASCADE
    ON UPDATE NO ACTION
) ENGINE = InnoDB;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
