<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ParticipantesModel;
use App\Models\AsignacionesModel;

class SorteoController extends BaseController
{
    protected $participantes;
    protected $asignaciones;

    public function __construct()
    {
        $this->participantes = new ParticipantesModel();
        $this->asignaciones = new AsignacionesModel();
    }

    /**
     * Panel administrativo
     */
    public function index()
    {
        $data['participantes'] = $this->participantes
            ->orderBy('nombre', 'ASC')
            ->findAll();

        $data['total'] = count($data['participantes']);

        $data['sorteo_realizado'] = $this->asignaciones->countAllResults() > 0;

        return view('sorteo/index', $data);
    }

    /**
     * Registrar participante
     */
    public function guardar()
    {
        if ($this->asignaciones->countAllResults() > 0) {
            return redirect()->to(base_url('sorteo'))
                ->with('error', 'El sorteo ya fue realizado.');
        }

        $nombre = trim($this->request->getPost('nombre'));

        if ($nombre === '') {
            return redirect()->to(base_url('sorteo'))
                ->with('error', 'Ingresa el nombre del participante.');
        }

        if (mb_strlen($nombre) > 150) {
            return redirect()->to(base_url('sorteo'))
                ->with('error', 'El nombre no puede superar los 150 caracteres.');
        }

        // Evitar nombres duplicados
        $existe = $this->participantes
            ->where('nombre', $nombre)
            ->first();

        if ($existe) {
            return redirect()->to(base_url('sorteo'))
                ->with('error', 'Este participante ya está registrado.');
        }

        $this->participantes->insert([
            'nombre' => $nombre,
            'token'  => bin2hex(random_bytes(32))
        ]);

        return redirect()->to(base_url('sorteo'))
            ->with('success', 'Participante agregado correctamente.');
    }

    /**
     * Eliminar participante
     */
    public function eliminar($id)
    {
        if ($this->asignaciones->countAllResults() > 0) {
            return redirect()->to(base_url('sorteo'))
                ->with('error', 'No puedes modificar participantes después del sorteo.');
        }

        $participante = $this->participantes->find($id);

        if (!$participante) {
            return redirect()->to(base_url('sorteo'))
                ->with('error', 'Participante no encontrado.');
        }

        $this->participantes->delete($id);

        return redirect()->to(base_url('sorteo'))
            ->with('success', 'Participante eliminado correctamente.');
    }

    /**
     * Realizar sorteo
     */
    public function realizar()
    {
        $db = db_connect();

        // Evitar realizar el sorteo dos veces
        if ($this->asignaciones->countAllResults() > 0) {
            return redirect()->to(base_url('sorteo'))
                ->with('error', 'El sorteo ya fue realizado.');
        }

        $participantes = $this->participantes->findAll();

        if (count($participantes) < 2) {
            return redirect()->to(base_url('sorteo'))
                ->with('error', 'Necesitas al menos 2 participantes.');
        }

        $ids = array_column($participantes, 'id');

        // Mezclar destinatarios hasta evitar coincidencias
        $destinatarios = $ids;
        $intentos = 0;

        do {
            shuffle($destinatarios);
            $valido = true;

            foreach ($ids as $i => $id) {
                if ($id === $destinatarios[$i]) {
                    $valido = false;
                    break;
                }
            }

            $intentos++;

        } while (!$valido && $intentos < 1000);

        if (!$valido) {
            return redirect()->to(base_url('sorteo'))
                ->with('error', 'No fue posible generar el sorteo.');
        }

        // Guardar todas las asignaciones
        $db->transBegin();

        try {
            foreach ($ids as $i => $id) {
                $this->asignaciones->insert([
                    'participante_id' => $id,
                    'destinatario_id' => $destinatarios[$i]
                ]);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Error al guardar las asignaciones.');
            }

            $db->transCommit();

            return redirect()->to(base_url('sorteo'))
                ->with('success', '¡El sorteo se realizó correctamente!');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Error en sorteo: ' . $e->getMessage());

            return redirect()->to(base_url('sorteo'))
                ->with('error', 'Ocurrió un error al realizar el sorteo.');
        }
    }

    
    /**
     * Pantalla pública del participante
     */
    public function participante($token)
    {
        $participante = $this->participantes
            ->where('token', $token)
            ->first();

        if (!$participante) {
            return view('sorteo/no_encontrado');
        }

        $totalAsignaciones = $this->asignaciones->countAllResults();

        if ($totalAsignaciones === 0) {
            return view('sorteo/pendiente');
        }

        // Verificar que este participante tenga asignación
        $asignacion = $this->asignaciones
            ->where('participante_id', $participante['id'])
            ->first();

        if (!$asignacion) {
            return view('sorteo/no_encontrado');
        }

        return view('sorteo/participante', [
            'participante' => $participante
        ]);
    }

    /**
     * Consultar destinatario mediante AJAX
     */
    public function descubrir()
    {
        $token = $this->request->getPost('token');

        if (!$token) {
            return $this->response->setStatusCode(400)
                ->setJSON([
                    'success' => false,
                    'message' => 'Token no proporcionado.'
                ]);
        }

        $participante = $this->participantes
            ->where('token', $token)
            ->first();

        if (!$participante) {
            return $this->response->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => 'Participante no encontrado.'
                ]);
        }

        $db = db_connect();

        $resultado = $db->table('asignaciones a')
            ->select('destinatario.nombre')
            ->join(
                'participantes destinatario',
                'destinatario.id = a.destinatario_id'
            )
            ->where('a.participante_id', $participante['id'])
            ->get()
            ->getRowArray();

        if (!$resultado) {
            return $this->response->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => 'Todavía no hay un resultado disponible.'
                ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'nombre' => $resultado['nombre']
        ]);
    }

}