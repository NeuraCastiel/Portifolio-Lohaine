<?php

    $nome = addcslashes($_POST['Nome']);
    $email = addcslashes($_POST['Email']);
    $numero = addcslashes($_POST['Numero']);

    $para = "caiomoraesdecastro@gmail.com";
    $assunto = "Dados Portfolio";

    $corpo = "Nome: ".$nome."\n"."Email: ".$email"\n"."Numero: ".$numero;

    $cabeca = "From: lohainevitoria850@gmail.com"."\n"."Reply-to: ".$email."\n"."X=Mailer:PHP/".phpversion();

    if(mail($para,$assunto,$corpo,$cabeca)){
        echo("Email enviado com sucesso");
    }else{
        echo("Erro ao enviar o email");
    }
?>