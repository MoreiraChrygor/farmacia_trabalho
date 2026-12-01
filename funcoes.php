<?php
/**
 * Classifica a validade de um lote usando a data atual do servidor.
 *
 * Retorna: Sem estoque, Vencido, Vence em breve ou Disponível.
 * Considera "em breve" os lotes que vencem nos próximos 30 dias.
 */
function statusValidade(string $dataValidade, ?int $quantidade = null): string
{
    if ($quantidade !== null && $quantidade <= 0) {
        return 'Sem estoque';
    }

    $validade = DateTimeImmutable::createFromFormat('!Y-m-d', $dataValidade);
    $erros = DateTimeImmutable::getLastErrors();

    if (!$validade || ($erros !== false && ($erros['warning_count'] > 0 || $erros['error_count'] > 0))) {
        throw new InvalidArgumentException('Data de validade inválida. Use o formato AAAA-MM-DD.');
    }

    $hoje = new DateTimeImmutable('today');
    if ($validade < $hoje) {
        return 'Vencido';
    }

    if ($validade <= $hoje->modify('+30 days')) {
        return 'Vence em breve';
    }

    return 'Disponível';
}
