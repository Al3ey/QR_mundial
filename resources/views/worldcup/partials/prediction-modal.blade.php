<div class="modal-overlay" id="predictionModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Haz tu prediccion</h3>
            <button type="button" class="modal-close" onclick="closePredictionModal()">&times;</button>
        </div>

        <div class="modal-body">
            <p class="match-info" id="matchInfo"></p>
            <p class="match-datetime-info" id="matchDateTime"></p>

            <form id="predictionForm" method="POST" action="{{ route('worldcup.prediction.store') }}">
                @csrf
                <input type="hidden" name="id_partido" id="partidoId" value="">
                <input type="hidden" name="fixture_id" id="fixtureId" value="">

                <div class="prediction-inputs">
                    <div class="prediction-input-group">
                        <label for="goles_local">Local</label>
                        <input type="number" name="goles_local_predicho" id="goles_local" min="0" max="20" required>
                    </div>

                    <span class="prediction-vs">VS</span>

                    <div class="prediction-input-group">
                        <label for="goles_visitante">Visitante</label>
                        <input type="number" name="goles_visitante_predicho" id="goles_visitante" min="0" max="20" required>
                    </div>
                </div>

                <div class="prediction-result-select">
                    <label>Resultado predicho:</label>
                    <select name="resultado_predicho" required>
                        <option value="">Selecciona...</option>
                        <option value="local">Local gana</option>
                        <option value="empate">Empate</option>
                        <option value="visitante">Visitante gana</option>
                    </select>
                </div>

                @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="modal-actions">
                    <button type="button" class="btn btn-muted" onclick="closePredictionModal()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar prediccion</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.85);
    z-index: 1000;
    align-items: center;
    justify-content: center;
}

.modal-overlay.active {
    display: flex;
}

.modal-content {
    background: linear-gradient(145deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05)), #101114;
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 20px;
    padding: 30px;
    max-width: 450px;
    width: 90%;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.modal-header h3 {
    color: white;
    font-family: 'Oswald', sans-serif;
    font-size: 1.5rem;
    margin: 0;
}

.modal-close {
    background: none;
    border: none;
    color: #999;
    font-size: 2rem;
    cursor: pointer;
    line-height: 1;
}

.modal-close:hover {
    color: white;
}

.match-info {
    color: white;
    font-size: 1.2rem;
    font-weight: bold;
    text-align: center;
    margin-bottom: 5px;
}

.match-datetime-info {
    color: #aaa;
    font-size: 0.9rem;
    text-align: center;
    margin-bottom: 25px;
}

.prediction-inputs {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    margin-bottom: 25px;
}

.prediction-input-group {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.prediction-input-group label {
    color: #ccc;
    font-size: 0.85rem;
}

.prediction-input-group input {
    width: 80px;
    height: 60px;
    text-align: center;
    font-size: 2rem;
    font-weight: bold;
    color: white;
    background: rgba(5, 7, 11, 0.82);
    border: 2px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    outline: none;
}

.prediction-input-group input:focus {
    border-color: var(--color-primary, #0077e6);
    box-shadow: 0 0 0 4px rgba(0, 119, 230, 0.2);
}

.prediction-vs {
    color: #666;
    font-size: 1.5rem;
    font-weight: bold;
}

.prediction-result-select {
    margin-bottom: 25px;
}

.prediction-result-select label {
    display: block;
    color: #ccc;
    font-size: 0.9rem;
    margin-bottom: 8px;
}

.prediction-result-select select {
    width: 100%;
    height: 50px;
    padding: 0 14px;
    color: white;
    background: rgba(5, 7, 11, 0.82);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 14px;
    font-size: 1rem;
    outline: none;
}

.prediction-result-select select:focus {
    border-color: var(--color-primary, #0077e6);
}

.modal-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

.btn {
    height: 46px;
    padding: 0 24px;
    border-radius: 12px;
    font-weight: 900;
    font-size: 0.9rem;
    cursor: pointer;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.btn-primary {
    background: linear-gradient(135deg, #0077e6, #0056ad);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0088ff, #0066cc);
}

.btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-muted {
    background: rgba(255, 255, 255, 0.07);
    color: #ccc;
    border: 1px solid rgba(255, 255, 255, 0.14);
}

.btn-muted:hover {
    background: rgba(255, 255, 255, 0.12);
}

.alert {
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 20px;
}

.alert-error {
    background: rgba(230, 0, 43, 0.16);
    color: #ffc8d2;
    border: 1px solid rgba(230, 0, 43, 0.3);
}

.alert-success {
    background: rgba(22, 163, 74, 0.16);
    color: #b7f7d0;
    border: 1px solid rgba(22, 163, 74, 0.3);
}
</style>