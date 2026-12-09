<?php
 // Conexão com o banco de dados (PDO).
  // As credenciais ficam em /var/www/config_estacionamento.php, fora da pasta pública.
  declare(strict_types=1);
    
  function db(): PDO
  {
       static $pdo = null;
       if ($pdo instanceof PDO) {
          return $pdo;
      }
   
      $arquivo = getenv('ESTAC_CONFIG') ?: dirname(__DIR__, 3) . '/config_estacionamento.php';
      if (!is_file($arquivo)) {
          error_log('Estacionamento: arquivo de configuração não encontrado em ' . $arquivo);
          http_response_code(500);
          exit('Erro de configuração do sistema. Avise o administrador.');
      }
      $cfg = require $arquivo;
   
      $opcoes = [
          PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
          PDO::ATTR_EMULATE_PREPARES   => false,
      ];
   
      try {
          if (!empty($cfg['dsn'])) {
              // Usado apenas em testes locais.
              $pdo = new PDO($cfg['dsn'], null, null, $opcoes);
              if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
                  $pdo->sqliteCreateFunction('HOUR', fn($d) => (int) substr((string) $d, 11, 2), 1);
                  $pdo->exec('PRAGMA foreign_keys = ON');
              }
          } else {
              $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $cfg['host'], $cfg['banco']);
              $pdo = new PDO($dsn, $cfg['usuario'], $cfg['senha'], $opcoes);
          }
      } catch (PDOException $ex) {
          error_log('Estacionamento: falha na conexão com o banco: ' . $ex->getMessage());
          http_response_code(500);
          exit('Não foi possível conectar ao banco de dados. Avise o administrador.');
      }
      return $pdo;
  }
   
  // Trava a linha lida até o fim da transação (evita duas entradas na mesma vaga ao mesmo tempo).
  function para_atualizar(): string
  {
      return db()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
  }
