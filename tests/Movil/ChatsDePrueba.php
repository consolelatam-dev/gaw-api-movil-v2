<?php

/** Va con ClasesDePrueba, CursosDePrueba y FamiliaDePrueba. */
trait ChatsDePrueba
{
    /** @return array [id del docente, id del alumno, id de la conversación, id de la clase] */
    private function conversacion()
    {
        list($mario, $clase, $luis) = $this->docenteConClase('Luis');

        return [$mario, $luis, $this->abierta($clase, $luis, $mario), $clase];
    }

    private function abierta($claseId, $alumnoId, $docenteId)
    {
        $id = DB::table('chat_conversaciones')->insertGetId([
            'docente_curso_id' => $claseId, 'alumno_id' => $alumnoId, 'docente_id' => $docenteId,
            'creada_en' => date('Y-m-d H:i:s'),
        ]);
        DB::table('chat_participantes')->insert([
            ['conversacion_id' => $id, 'user_id' => $alumnoId], ['conversacion_id' => $id, 'user_id' => $docenteId],
        ]);

        return $id;
    }

    private function mandar($usuarioId, $chatId, array $pedido)
    {
        $this->json('POST', "/mobile/v2/chats/$chatId/mensajes", $pedido + ['numero_unico' => $this->numeroNuevo()], [
            'Authorization' => 'Bearer ' . $this->token($usuarioId),
        ]);
    }

    private function envia($usuarioId, $chatId, $texto, $numero = null, $estado = 201)
    {
        $this->mandar($usuarioId, $chatId, ['texto' => $texto, 'numero_unico' => $numero ?: $this->numeroNuevo()]);
        $this->assertResponseStatus($estado);

        return $this->cuerpo();
    }

    /** Directo en la base, para una conversación cerrada o para pasar el límite por minuto. */
    private function ponerMensaje($chatId, $autorId, $texto)
    {
        $id = DB::table('chat_mensajes')->insertGetId([
            'conversacion_id' => $chatId, 'autor_id' => $autorId, 'texto' => $texto,
            'numero_unico' => $this->numeroNuevo(), 'enviado_en' => date('Y-m-d H:i:s'),
        ]);
        DB::table('chat_participantes')->where('conversacion_id', $chatId)->update(['ultimo_id' => $id]);

        return $id;
    }

    private function numeroNuevo()
    {
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex(random_bytes(16)), 4));
    }

    /** @return array [ultimo_id, leido_hasta, sin_leer, avisar_desde] */
    private function participante($chatId, $usuarioId)
    {
        $fila = DB::table('chat_participantes')->where(['conversacion_id' => $chatId, 'user_id' => $usuarioId])->first();

        return [(int) $fila->ultimo_id, (int) $fila->leido_hasta, (int) $fila->sin_leer, $fila->avisar_desde];
    }
}
