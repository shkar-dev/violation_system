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
            <form class="modal-body" method="POST" action="{{ route('dashboard.user.store') }}">
                @csrf
                @if (session('success'))
                    @livewire('alert.alert_box', ['message' => session('success'), 'type' => 'success', 'icon' => 'check-circle'])
                @endif
                <div class="row " style="direction: rtl">
                    <div class="col-6">
                        <div class="row">
                            <div class="col">
                                <div class="row   py-2">
                                    <h6 style="width: fit-content">ناو بەکارهێنەر </h6>
                                </div>
                                <input type="text" class="form-control" autofocus tabindex="1"
                                    id="exampleFormControlInput1" placeholder=" ناوی بەکارهێنەر  " name="username">
                            </div>
                            <div class="col">
                                <div class="row   py-2">
                                    <h6 style="width: fit-content">وشەی تێپەڕ </h6>
                                </div>
                                <input type="text" class="form-control" autofocus tabindex="2"
                                    id="exampleFormControlInput1" placeholder=" وشەی تێپەڕ  " name="password">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="row   py-2">
                                    <h6 style="width: fit-content">ئیمەڵ</h6>
                                </div>
                                <input type="text" class="form-control" autofocus tabindex="3"
                                    id="exampleFormControlInput1" placeholder=" ئیمەڵ    " name="email">
                            </div>
                            <div class="col">

                                <div class="row   py-2">
                                    <h6 style="width: fit-content">ڕۆڵ دیاریبکە </h6>
                                </div>
                                <select class="form-control" style="direction: rtl" name="role" tabindex="4">
                                    <option selected disabled> ڕۆڵ دیاریبکە</option>
                                    @foreach ($data as $row)
                                        <option value="{{ $row->id }}">{{ $row->role }}</option>
                                    @endforeach

                                </select>
                            </div>
                        </div>
                        <div class="row px-2 py-3">
                            <button class="btn btn-success px-0" type="submit" tabindex="5"> زیادکردن</button>
                        </div>
                    </div>
                    <div class="col-6">
                        <table id="violation_table" class="display" style="width:100%;direction: rtl">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" class=" inline-block " style="display: inline-block" /></th>
                                    <th>ناوی بەکارهێنەر</th>
                                    <th> ئیمەیڵ</th>
                                    <th>ڕۆل</th>
                                    <th>زیاتر ببینە</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($allUsers as $index => $user)
                                    <tr>
                                        <td style="text-align: right"><input type="checkbox" class=" inline-block "
                                                style="display: inline-block" /> &nbsp; &nbsp;-
                                            <span>{{ ++$index }}</span>
                                        </td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->role_id == 1 ? 'Administrator' : 'User' }}</td>
                                        <td> <x-delete-item-button :id="$user->id" :routeName="route('dashboard.user.delete')" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </form>
        </div>
    </div>
@endsection
