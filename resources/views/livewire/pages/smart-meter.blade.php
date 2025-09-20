@extends('layouts.app')
@section('section')
    <div>

        <div class="heading-block">
            @livewire('heading_block', ['heading_title' => 'پێوەری زیرەک'])
            <div>
                <a type="button" class="btn btn-success" href="{{ route('dashboard.addSmartMeter') }}" wire:navigation>
                    <i class="fa fa-plus"></i>
                </a>
                <button class="btn btn-primary"><i class="fa fa-edit"></i> </button>
                <button class="btn btn-danger"><i class="fa fa-trash"></i> </button>
            </div>
        </div>

        <!-- Add zhmerkar Modal -->
        <div class="modal fade modal-lg" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header flex-row-reverse">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">زیادکردن</h1>
                        <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form class="modal-body">
                        <div class="row">
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content">ژمارەی حسابی</h6>
                                </div>
                                <input type="text" class="form-control" autofocus tabindex="1"
                                    id="exampleFormControlInput1" placeholder="ژمارەی حسابی">
                            </div>
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content">ژمارەی پێوەری کلاسیک </h6>
                                </div>
                                <input type="text" class="form-control" tabindex="3" id="exampleFormControlInput1"
                                    placeholder="ژمارەی پێوەری کلاسیک">
                            </div>
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content"> ناوی هاوبەش </h6>
                                </div>
                                <input type="text" class="form-control" tabindex="2" id="exampleFormControlInput1"
                                    placeholder=" ناوی هاوبەش  ">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content"> EA/EE ژمارەی پێوەری زیرەک</h6>
                                </div>
                                <input type="text" class="form-control" tabindex="2" id="exampleFormControlInput1"
                                    placeholder="ژمارەی پێوەری زیرەک">
                            </div>
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content">ژمارەی هاوبەش</h6>
                                </div>
                                <input type="text" class="form-control" autofocus tabindex="1"
                                    id="exampleFormControlInput1" placeholder="ژمارەی هاوبەش">
                            </div>

                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content"> بەروار</h6>
                                </div>
                                <input type="date" class="form-control" tabindex="2" id="exampleFormControlInput1"
                                    placeholder="بەروار">
                            </div>
                        </div>
                        <div class="row p-2">
                            <input type="file" />
                        </div>
                    </form>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">داخستن</button>
                        <button type="button" class="btn btn-primary">تۆمارکردن</button>
                    </div>
                </div>
            </div>
        </div>
        {{--    end modal add  violation --}}
        <div class="table-section">
            <table id="violation_table" class="display" style="width:100%;direction: rtl">
                <thead>
                    <tr>
                        <th><input type="checkbox" class=" inline-block " style="display: inline-block" /></th>
                        <th>ژمارەی هاوبەش</th>
                        <th>ناوی هاوبەش</th>
                        <th>ژمارەی پێوەر</th>
                        <th>بەروار</th>
                        <th>گرفت</th>
                        <th>سڕینەوە</th>
                        <th>زیاتر ببینە</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($data as $index => $meter)
                        <tr>
                            <td style="text-align: right"><input type="checkbox" class=" inline-block "
                                    style="display: inline-block" /> &nbsp; &nbsp;- <span>{{ ++$index }}</span></td>
                            <td>{{ $meter->account_number }}</td>
                            <td>{{ $meter->subscriber_name }}</td>
                            <td>{{ $meter->classic_meter }}-{{ $meter->new_smart_meter }}</td>
                            <td> {{ $meter->replaced_smart_meter }} </td>
                            <td>{{ $meter->date }}</td>
                            <td> <x-delete-item-button :id="$meter->id" :routeName="route('dashboard.deleteMeter')" /></td>
                            <td>
                                <span class="badge text-bg-primary">زیاتر <i class="fa fa-eye mx-1 "></i></span>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
@endsection
