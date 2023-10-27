<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Evaluations') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="card-body">
                        <div class="row p-2">
                            <div class="col-12">
                                <p><strong> Your Evaluations</strong></p>
                                <ul id="evaluations" class="list-unstyled overflow-auto" style="height: 45vh">
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @push('scripts')
        <script type="module">
            const evaluationsElement = document.getElementById('evaluations');

            window.axios.get('/api/evaluations', {
                headers: {
                    Authorization: `Bearer 2|wn8L8itoQYDcj7u4qpas3sb2cerMefArW3dk3yuf`
                }
            }).then((response) => {
                let evaluations = response.data.data.data;
                console.log(evaluations);
            });
            // tiempo real
            Echo.private("evaluations.{{ auth()->user()->id }}")
                .listen('EvaluationCreated', (e) => {
                    console.log('EvaluationCreated', e);
                }).listen('EvaluationUpdated', (e) => {
                    console.log('EvaluationUpdated', e)
                }).listen('EvaluationDeleted', (e) => {
                    console.log('EvaluationDeleted', e)
                })
        </script>
    @endpush

</x-app-layout>
