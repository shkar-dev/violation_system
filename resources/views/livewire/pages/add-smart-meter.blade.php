@extends('layouts.app')
@section('section')
    <div>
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
            <form class="modal-body" enctype="multipart/form-data" method="POST"
                action="{{ route('dashboard.storeSmartMeter') }}">
                @csrf
                @if (session('success'))
                    @livewire('alert.alert_box', ['message' => session('success'), 'type' => 'success', 'icon' => 'check-circle'])
                @endif
                <div class="row">
                    <div class="col-4" style="overflow-y: auto;height:350px">
                        <div class="row p-2">
                            <input type="file" id="filepond" name="images[]" multiple />
                        </div>
                        @error('images')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-8">
                        <div class="row">
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content">ژمارەی حسابی</h6>
                                </div>
                                <input type="text" class="form-control" autofocus tabindex="3"
                                    id="exampleFormControlInput1" placeholder="ژمارەی حسابی" name="account_number">
                                @error('account_number')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content">ژمارەی پێوەری کلاسیک </h6>
                                </div>
                                <input type="text" class="form-control" tabindex="2" id="exampleFormControlInput1"
                                    placeholder="ژمارەی پێوەری کلاسیک" name="classic_meter">
                                @error('classic_meter')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content"> ناوی هاوبەش </h6>
                                </div>
                                <input type="text" class="form-control" tabindex="1" id="exampleFormControlInput1"
                                    placeholder=" ناوی هاوبەش  " name="subscriber_name">
                                @error('subscriber_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content">کۆن EA/EE ژمارەی پێوەری زیرەک</h6>
                                </div>
                                <input type="text" class="form-control" tabindex="6" id="exampleFormControlInput1"
                                    placeholder="ژمارەی پێوەری زیرەک کۆن" name="replaced_smart_meter">
                                @error('replaced_smart_meter')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content">نوێ EA/EE ژمارەی پێوەری زیرەک</h6>
                                </div>
                                <input type="text" class="form-control" tabindex="5" id="exampleFormControlInput1"
                                    placeholder="ژمارەی پێوەری زیرەک نوێ" name="new_smart_meter">
                                @error('new_smart_meter')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content">ژمارەی هاوبەش</h6>
                                </div>
                                <input type="text" class="form-control" autofocus tabindex="4"
                                    id="exampleFormControlInput1" placeholder="ژمارەی هاوبەش" name="subscriber_number">
                                @error('subscriber_number')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content"> بەروار</h6>
                                </div>
                                <input type="date" class="form-control" tabindex="8" id="exampleFormControlInput1"
                                    placeholder="بەروار" name="date">
                                @error('date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content"> تێبینی</h6>
                                </div>
                                <input type="text" class="form-control" tabindex="9" id="exampleFormControlInput1"
                                    placeholder="  تێبینی" name="note">
                                @error('note')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="row px-2 py-3">
                            <button class="btn btn-success" type="submit"> تۆمارکردن <i
                                    class=" fa fa-floppy-disk mx-2"></i></button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <script>
            // Register plugins


            // Turn all file input elements into ponds
            FilePond.setOptions({
                allowMultiple: true,
                server: {
                    process: '/upload',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }
            });
            FilePond.create(document.querySelector('input.filepond'));
        </script>
    </div>
@endsection
