<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Portuguese (Brazil) language strings.
 *
 * @package     tool_muloginas
 * @copyright   2026 Anderson Blaine
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['creatingtoken'] = 'Preparando token para iniciar sessão como...';
$string['error_incognitoproblem'] = 'Erro ao iniciar a sessão de "Iniciar sessão como", certifique-se de que todas as janelas anônimas estão fechadas e tente novamente.';
$string['error_invalidrequest'] = 'Solicitação de "Iniciar sessão como" inválida detectada.';
$string['error_linkexpired'] = 'O link de "Iniciar sessão como" expirou, tente novamente se necessário.';
$string['error_notincognito'] = 'O link de "Iniciar sessão como" não foi aberto em uma nova janela anônima.';
$string['info_heading'] = 'Iniciar sessão como em {$a}';
$string['loggedinas'] = 'Você está agora conectado como o usuário "{$a}", saia ou feche esta janela ao terminar.';
$string['loggedoutprev'] = 'A sessão anterior de "Iniciar sessão como" do usuário "{$a}" foi encerrada.';
$string['loginas'] = 'Iniciar sessão como (via nova janela anônima)';
$string['loginas_a'] = 'Iniciar sessão como "{$a}"';
$string['logoutinfo'] = 'A sessão de "Iniciar sessão como" foi encerrada, feche esta janela para continuar.';
$string['messageprovider:loginas_notification'] = 'Notificação quando alguém inicia sessão como você';
$string['muloginas:loginas'] = 'Iniciar sessão como via janela anônima';
$string['notification_body'] = '{$a->realuser} iniciou sessão como você em {$a->site} em {$a->time}.';
$string['notification_subject'] = '{$a->realuser} iniciou sessão como você';
$string['notifytarget'] = 'Notificar os usuários-alvo';
$string['notifytarget_desc'] = 'Envia uma notificação ao usuário quando alguém inicia sessão como ele pela janela anônima.';
$string['pluginname'] = 'Iniciar sessão como via janela anônima';
$string['popup_link'] = 'Clique com o botão direito neste link e selecione <strong>Abrir link em janela anônima</strong> ou opção semelhante.';
$string['privacy:metadata'] = 'O plugin Iniciar sessão como armazena apenas tokens de solicitação de curta duração, excluídos automaticamente em poucos dias';
$string['privacy:metadata:targetuserid'] = 'ID do usuário alvo';
$string['privacy:metadata:tool_muloginas_request:tableexplanation'] = 'Tokens de solicitação de "Iniciar sessão como"';
$string['privacy:metadata:userid'] = 'ID do usuário';
$string['taskcron'] = 'Tarefa de limpeza de tokens de "Iniciar sessão como"';
