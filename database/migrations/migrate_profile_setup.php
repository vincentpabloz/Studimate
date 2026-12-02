<?php
// Run once from the project root: php database/migrations/migrate_profile_setup.php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/../../config/db.php';

function profileSetupColumnExists(PDO $pdo,string $column):bool
{
  $query=$pdo->prepare('SHOW COLUMNS FROM users LIKE ?');
  $query->execute([$column]);
  return(bool)$query->fetch();
}

$columns=[
  'nickname'=>'ALTER TABLE users ADD COLUMN nickname VARCHAR(50) DEFAULT NULL',
  'age'=>'ALTER TABLE users ADD COLUMN age TINYINT UNSIGNED DEFAULT NULL',
  'profile_completed'=>'ALTER TABLE users ADD COLUMN profile_completed TINYINT(1) NOT NULL DEFAULT 1',
];
foreach($columns as $column=>$sql){
  if(!profileSetupColumnExists($pdo,$column)){
    $pdo->exec($sql);
    echo"Added users.{$column}\n";
  }
}
echo"Profile setup migration complete.\n";
