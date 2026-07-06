@extends('backend.layouts.master')

@section('main-content')

{{--    @dd($errors);--}}
<div class="card">
    <h5 class="card-header">{{__((isset($product)?'Edit':'Add').' Product')}}</h5>

    <div class="card-body">
        <x-form :route="isset($product)?route('product.update',$product):route('product.store')" :method="isset($product)?'PATCH':null">
            <x-form.input name="title" label="Title"  value="{{$product->title??null}}" req/>
            <x-form.textarea name="summary" lable="Summary" value="{{$product->summary??null}}" req/>
            <x-form.textarea name="description" lable="Description" value="{{$product->description??null}}"/>
            <x-form.checkbox name="is_featured" label="Featured" checked="{{$product->is_featured??null}}"/>
            <x-form.select name="cat_id" label="Categories" :options="$categories" :keys="['val'=>'id','label'=>'title']"
                           firstOption="--Select any category--" selected="{{$product->cat_id??null}}" req/>
            <x-form.select groupId="child_cat_div" name="child_cat_id" label="Sub Category" firstOption="--Select any category--"
                           groupClass="{{($errors->has('child_cat_id') or !empty(old('child_cat_id',$product->child_cat_id??'')) )?'':'d-none'}}"
                           req/>

            <x-form.input name="price" type="number" value="{{$product->price??null}}" req/>
            <x-form.input name="discount" type="number" label="Discount(%)" value='0' placeHolder="Enter Discount"
                          min="0" max="100" value="{{$product->discount??0}}"/>

            <x-form.select name="currency_id" :options="$currencies" selected="{{$product->currency_id??baseCurrency()}}"/>

            <x-form.input name="size" label="Size" value="{{$product->size??null}}" placeHolder="{{__('As Example')}} l,xl,m {{__('Or')}} 35,33,44"/>

            <x-form.select name="brand_id" label="Brand" :options="$brands" :keys="['val'=>'id','label'=>'title']" firstOption="--Select Brand--" selected="{{$product->brand_id??0}}"/>
            <x-form.select name="condition" :options="['default','new','hot']" selected="{{$product->condition??0}}"/>

            <x-form.input name="stock" label="Quantity" min="0" value="{{$product->stock??null}}" placeholder="Enter quantity" req/>

            <x-form.image name="photo" value="{{$product->photo??null}}" req/>
            <x-form.select name="status" :options="['active','inactive']" selected="{{$product->status??0}}" trans />

        </x-form>

    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
@endpush
@push('scripts')
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

<script>
    $('#photo').filemanager('image');

    $(document).ready(function() {
      $('#summary').summernote({
        placeholder: {{\Illuminate\Support\Js::from(__("Write short description....."))}},
          tabsize: 2,
          height: 100
      });
    });

    $(document).ready(function() {
      $('#description').summernote({
        placeholder: {{\Illuminate\Support\Js::from(__("Write detail description....."))}},
          tabsize: 2,
          height: 150
      });
    });
    // $('select').selectpicker();

</script>

<script>
    var  child_cat_id='{{$product->child_cat_id??null}}';
    // alert(child_cat_id);
    $('#cat_id').change(function(){
        var cat_id=$(this).val();

        if(cat_id !=null){
            // ajax call
            $.ajax({
                url:"/admin/category/"+cat_id+"/child",
                type:"POST",
                data:{
                    _token:"{{csrf_token()}}"
                },
                success:function(response){
                    if(typeof(response)!='object'){
                        response=$.parseJSON(response);
                    }
                    var html_option="<option value=''>--Select any one--</option>";
                    if(response.status){
                        var data=response.data;
                        if(response.data){
                            $('#child_cat_div').removeClass('d-none');
                            $.each(data,function(id,title){
                                html_option += "<option value='"+id+"' "+(child_cat_id==id ? 'selected ' : '')+">"+title+"</option>";
                            });
                        }
                        else{
                            console.log('no response data');
                        }
                    }
                    else{
                        $('#child_cat_div').addClass('d-none');
                    }
                    $('#child_cat_id').html(html_option);

                }
            });
        }
        else{

        }

    });

    if(child_cat_id!=null){
        $('#cat_id').change();
    }
</script>
@endpush
