@if ($errors->any())
    <div role="alert" class="flex items-start gap-gutter-sm rounded-md border border-red-200 bg-red-50 px-gutter-md py-gutter-sm text-red-800">
        <span class="material-symbols-outlined mt-0.5 shrink-0" style="font-size: 20px;" aria-hidden="true">error</span>
        <div class="flex flex-col gap-1">
            <p class="font-label text-label-lg">Periksa kembali data yang diisi</p>
            <ul class="list-disc pl-5 font-body text-body-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
