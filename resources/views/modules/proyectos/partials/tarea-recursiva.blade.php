@php
    $nivel = $nivel ?? 0;
@endphp

<tr class="fase-{{ $faseId }} d-none">

    <td>{{ $proyecto->idproyecto }}</td>

    <td style="padding-left: {{ 20 + ($nivel * 25) }}px">
        {!! str_repeat('└── ', $nivel) !!} {{ $tarea->tarea }}
    </td>

    <td>{{ $tarea->idtarea }}</td>
    <td>{{ $tarea->fecha ?? '-' }}</td>
    <td>{{ $tarea->idusuario ?? '-' }}</td>
    <td>{{ $tarea->estado }}</td>
    <td>{{ $tarea->fechaini ?? '-' }}</td>
    <td>{{ $tarea->fechafin ?? '-' }}</td>
    <td>{{ $tarea->fechainiprevista ?? '-' }}</td>
    <td>{{ $tarea->fechafinprevista ?? '-' }}</td>
    <td>{{ $tarea->prioridad ?? '-' }}</td>

    <td class="text-center">
        <button class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil"></i>
        </button>
        <button class="btn btn-outline-danger btn-sm">
            <i class="bi bi-trash"></i>
        </button>
    </td>
</tr>

{{-- 🔁 LLAMADA RECURSIVA --}}
@foreach($tareas->where('tareapadre', $tarea->idtarea) as $hija)
    @include(
        'modules.proyectos.partials.tarea-recursiva',
        [
            'tarea'   => $hija,
            'tareas'  => $tareas,
            'faseId'  => $faseId,
            'nivel'   => $nivel + 1,
            'proyecto'=> $proyecto
        ]
    )
@endforeach
