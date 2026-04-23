<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="bg-white rounded shadow-sm p-3 h-100">
            <h5 class="mb-3 text-dark">ToDo kokkuvõte</h5>
            <div class="mb-2 text-dark">
                Valmis tehtud ülesandeid:
                <strong>{{ data_get($todoStats, 'done', 0) }} / {{ data_get($todoStats, 'total', 0) }}</strong>
            </div>
            <div class="progress" style="height: 10px;">
                <div class="progress-bar bg-success"
                     role="progressbar"
                     style="width: {{ data_get($todoSummary, 'completion_percent', 0) }}%;"
                     aria-valuenow="{{ data_get($todoSummary, 'completion_percent', 0) }}"
                     aria-valuemin="0"
                     aria-valuemax="100"></div>
            </div>
            <div class="mt-2 text-muted small">
                Täituvus: {{ data_get($todoSummary, 'completion_percent', 0) }}%
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="bg-white rounded shadow-sm p-3 h-100">
            <h5 class="mb-3 text-dark">Olukorra märguanded</h5>
            <div class="mb-2">
                <span class="badge bg-danger me-2">{{ data_get($todoStats, 'overdue', 0) }}</span>
                <span class="text-dark">Tähtaeg ületatud ülesanded</span>
            </div>
            <div class="mb-2">
                <span class="badge bg-primary me-2">{{ data_get($todoStats, 'due_today', 0) }}</span>
                <span class="text-dark">Tänase tähtajaga ülesanded</span>
            </div>
            <div>
                <span class="badge bg-secondary me-2">{{ data_get($todoStats, 'no_due_date', 0) }}</span>
                <span class="text-dark">Ilma tähtajata ülesanded</span>
            </div>
        </div>
    </div>
</div>
