@component('layouts.app')
    @section('section')
        <div>
            <div class="heading-block">
                @livewire('heading_block', ['heading_title' => 'ژمێرکارەکان'])
                <div>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <i class="fa fa-plus"></i>
                    </button>
                    <button class="btn btn-primary"><i class="fa fa-edit"></i> </button>
                    <button class="btn btn-danger"><i class="fa fa-trash"></i> </button>
                </div>
            </div>

            <!-- Add zhmerkar Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header flex-row-reverse">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">زیادکردنی ژمێرکار</h1>
                            <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form class="modal-body">
                            <div class="mb-3 add-person-modal">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content">ناوی ژمێرکار</h6>
                                </div>
                                <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="ناو...">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content">ژمارەی مۆر</h6>
                                </div>
                                <input type="text" class="form-control" id="exampleFormControlInput1"
                                    placeholder="ژمارەی مۆر...">
                                <div class="row justify-end py-2">
                                    <h6 style="width: fit-content">کەرت </h6>
                                </div>
                                <select class="form-control" style="direction: rtl">
                                    <option selected disabled>کەرت دیاریبکە</option>
                                    <option value="">1</option>
                                    <option value="">2</option>
                                    <option value="">3</option>
                                    <option value="">4</option>
                                </select>
                            </div>
                        </form>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">داخستن</button>
                            <button type="button" class="btn btn-primary">تۆمارکردن</button>
                        </div>
                    </div>
                </div>
            </div>
            @livewire('table-section')
        </div>
    @endsection
