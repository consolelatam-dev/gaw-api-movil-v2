<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Message;

class MessageController extends Controller
{
    private $message;
    private $result;
    private $records;
    private $statusCode;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $newMessage = new Message();
            $newMessage->fill($request->only('from', 'to', 'content', 'type'));
            $savedMessage = $newMessage->save();

            if (!$savedMessage) {
                throw new \Exception("No fue posible almacenar el registro.");
            } else {
                DB::commit();
                $this->records    = $newMessage;
                $this->message    = 'El registro se almaceno correctamente.';
                $this->result     = true;
                $this->statusCode = 200;
            }
        } catch (\Exception $e) {
            DB::rollback();
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'Ocurrio un error!';
            $this->result     = false;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function messagesBetweenTwoUsers(Request $request) {
        try {
            $query = null;
            $limit = 30;
            $firstId = $request->from;
            $secondId = $request->to;
            $cursor = $request->cursor;

            if ($cursor > 0) {
                $query = DB::table('messages as m')
                    ->select('*')
                    ->where(function($query) use($firstId, $secondId) {
                        $query->whereRaw('m.from = ? and m.to = ?', [$firstId, $secondId])
                            ->orWhereRaw('m.from = ? and m.to = ?', [$secondId, $firstId]);
                    })
                    ->where('m.id', '<', $cursor)
                    ->orderBy('m.created_at', 'desc')
                    ->limit($limit)
                    ->get();
            } else {
                $query = DB::table('messages as m')
                    ->select('*')
                    ->whereRaw('m.from = ? and m.to = ?', [$firstId, $secondId])
                    ->orWhereRaw('m.from = ? and m.to = ?', [$secondId, $firstId])
                    ->orderBy('m.created_at', 'desc')
                    ->limit($limit)
                    ->get();
            }

            if ($query->count() > 0) {
                $this->result  = true;
                $this->message = 'success';
                $this->records = $query;
                $this->statusCode = 200;
            } else {
                $this->result  = false;
                $this->message = 'failure';
                $this->records = null;
                $this->statusCode = 400;
            }
        } catch (\Exception $e) {
            $this->result     = false;
            $this->message    = env('APP_DEBUG') ? $e->getMessage() : 'failure';
            $this->records    = null;
            $this->statusCode = 500;
        } finally {
            $response = [
                'result'  => $this->result,
                'message' => $this->message,
                'records' => $this->records,
            ];
            return response()->json($response, $this->statusCode);
        }
    }
}
