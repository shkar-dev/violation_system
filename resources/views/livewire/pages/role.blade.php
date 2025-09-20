@extends('layouts.app')
@section('section')
    <div>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

        <div class="heading-block">
            @livewire('heading_block', ['heading_title' => ' زیادکردنی پێوەری زیرەک '])
            <div>
                <button class="btn btn-warning "><i class="fa fa-rotate-left mx-2"></i>سڕینەوە </button>
                <a class="btn btn-primary" href="{{ route('dashboard.smartMeter') }}" wire:navigate><i
                        class="fa fa-list-ol mx-2"></i> لیستی
                    پێوەرەکان</a>
            </div>
        </div>
        <div class="row p-5">

            @if (session('success'))
                @livewire('alert.alert_box', ['message' => session('success'), 'type' => 'success', 'icon' => 'check-circle'])
            @endif
            <div class="row " style="direction: rtl">
                <div class="col-6">
                    <form class="modal-body" method="POST" action="{{ route('dashboard.role.add') }}">
                        @csrf
                        <div class="row">
                            <div class="col">
                                <div class="row   py-2">
                                    <h6 style="width: fit-content">Role </h6>
                                </div>
                                <input type="text" class="form-control" autofocus tabindex="1"
                                    id="exampleFormControlInput1" placeholder=" Role  " name="role">
                            </div>
                        </div>
                        <div class="row px-2 py-3">
                            <button class="btn btn-success px-0" type="submit"> زیادکردن</button>
                        </div>
                    </form>
                </div>
                <div class="col-6">
                    <table id="role_table" class="display" style="width:100%;direction: rtl" wire:ignore>
                        <thead>
                            <tr>
                                <th><input type="checkbox" class=" inline-block " style="display: inline-block" /></th>
                                <th>ڕۆڵەکان </th>
                                <th>سڕینەوە </th>

                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($data as $index => $row)
                                <tr>
                                    <td style="text-align: right"><input type="checkbox" class=" inline-block "
                                            style="display: inline-block" /> &nbsp; &nbsp;- <span>{{ ++$index }}</span>
                                    </td>
                                    <td>{{ $row->role }}</td>
                                    <td>
                                        <x-delete-item-button :id="$row->id" :routeName="route('dashboard.role.delete')" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script>
            new DataTable('#role_table');
            document.addEventListener('livewire:load', function() {
                initializeDataTable(); // Initialize on page load

                Livewire.on('dataUpdated', function() {
                    $('#role_table').DataTable().clear().destroy(); // Clear and destroy
                    initializeDataTable(); // Re-initialize
                });
            });

            function initializeDataTable() {
                $('#role_table').DataTable(); // Initialize DataTable
            }
        </script>
    </div>
@endsection
