<?php
    function diaSemana() {
        $dias = [
            "Domingo",
            "Segunda-feira",
            "Terça-feira",
            "Quarta-feira",
            "Quinta-feira",
            "Sexta-feira",
            "Sábado"
        ];
        $numeroDia = date("w");
        return $dias [$numeroDia];
    }
    function retornaMes(){
        $meses = [
            "Janeiro",
            "Fevereiro",
            "Março",
            "Abril",
            "Maio",
            "Junho",
            "Julho",
            "Agosto",
            "Setembro",
            "Outubro",
            "Novembro",
            "Dezembro"
        ];
        $numeroMes = date("n");
        return $meses[$numeroMes - 1];
    }
    echo "Hoje é: ".diaSemana().", ".date("d")." de ".retornaMes()." de ".date("Y");
?>