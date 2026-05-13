@php($estado = $item->estado ?? null)

@if(in_array($module, ['equipos'], true))
    @if($estado !== 'activo')
        <form method="POST" action="{{ route('admin.equipos.activar', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-success" type="submit">Activar</button></form>
    @endif
    @if($estado !== 'inactivo')
        <form method="POST" action="{{ route('admin.equipos.desactivar', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-warning" type="submit">Desactivar</button></form>
    @endif
@elseif($module === 'ligas')
    @if($estado !== 'activa')
        <form method="POST" action="{{ route('admin.ligas.activar', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-success" type="submit">Activar</button></form>
    @endif
    @if($estado !== 'inactiva')
        <form method="POST" action="{{ route('admin.ligas.desactivar', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-warning" type="submit">Desactivar</button></form>
    @endif
@elseif($module === 'partidos')
    <form method="POST" action="{{ route('admin.partidos.en_vivo', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-primary" type="submit">En vivo</button></form>
    <form method="POST" action="{{ route('admin.partidos.suspender', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-warning" type="submit">Suspender</button></form>
    <form method="POST" action="{{ route('admin.partidos.cancelar', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-danger" type="submit">Cancelar</button></form>
    <form method="POST" action="{{ route('admin.partidos.finalizar', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-success" type="submit">Finalizar</button></form>
@elseif($module === 'predicciones')
    @if($estado !== 'anulada')
        <form method="POST" action="{{ route('admin.predicciones.anular', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-danger" type="submit">Anular</button></form>
    @else
        <form method="POST" action="{{ route('admin.predicciones.restaurar', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-success" type="submit">Restaurar</button></form>
    @endif
@elseif($module === 'premios')
    @if($estado !== 'activo')
        <form method="POST" action="{{ route('admin.premios.activar', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-success" type="submit">Activar</button></form>
    @endif
    @if($estado !== 'inactivo')
        <form method="POST" action="{{ route('admin.premios.desactivar', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-warning" type="submit">Desactivar</button></form>
    @endif
    @if($estado !== 'entregado')
        <form method="POST" action="{{ route('admin.premios.marcar_entregado', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-primary" type="submit">Entregado</button></form>
    @endif
@elseif($module === 'notificaciones')
    @if($estado !== 'cancelada')
        <form method="POST" action="{{ route('admin.notificaciones.cancelar', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-danger" type="submit">Cancelar</button></form>
    @endif
    @if($estado !== 'enviada')
        <form method="POST" action="{{ route('admin.notificaciones.marcar_enviada', $item) }}">@csrf @method('PATCH')<button class="admin-button admin-button-success" type="submit">Marcar enviada</button></form>
    @endif
@endif
