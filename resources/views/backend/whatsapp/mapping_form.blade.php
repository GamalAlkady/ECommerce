@if(isset($templateInfo))
    <div class="card">
        <div class="card-body">
            <pre class="header_data_text hidden" data-text="{{$templateInfo->header_data_text}}">{{$templateInfo->header_data_text}}</pre>
            <pre class="body_data hidden" data-text="{{$templateInfo->body_data}}">{{$templateInfo->body_data}}</pre>
            <pre class="footer_data hidden" data-text="{{$templateInfo->footer_data}}">{{$templateInfo->footer_data}}</pre>

            <div class="row">
                <div class="col-md-12">
                    @if($templateInfo->header_params_count > 0)
                        <div class="row">
                        <div class="col-md-12">
                            <div class="panel_s">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="request_url" class="control-label">
                                                <i class="fa fa-question-circle" data-toggle="tooltip" data-title="{{__('tootltip_template_headers')}}" data-original-title="" title=""></i>
                                                <b>{{__('Template Header Params')}}</b>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <?php
                                        if (isset($templateInfo->template_map->header_params)) {
                                            $header_params = $templateInfo->template_map->header_params;
                                        }
                                        ?>
{{--                                        @dd($header_params)--}}
                                        <?php for ($i = 0; $i < $templateInfo->header_params_count; $i++) { ?>
                                        <div class="col-md-4 col-xs-6">
                                            <x-form.input name="header_params_key[]" label="key" value="{{ ($i+1) }}" readonly />

                                        </div>
{{--                                            {{$header_params}}--}}
                                        <div class="col-md-8 col-xs-6">
                                            <x-form.autoComplate name="header_params[]" label="value" value="{{$header_params[$i] ?? ''}}"
                                                                 class="header_param_text mentionable" id="{{'header_params'.$i}}" :mergeFields="getMergeFields()" />
                                            <span style="display: none;" class="header_custom_choice_span" id="header_custom_choice_span_0"><i class="fa fa-times"></i></span>
                                        </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <?php if ($templateInfo->body_params_count > 0) { ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="panel_s">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="request_url" class="control-label">
                                                <i class="fa fa-question-circle" data-toggle="tooltip" data-title="<?php echo __('tootltip_template_body'); ?>" data-original-title="" title=""></i>
                                                <b><?php echo __('Template Body Params'); ?></b>
                                            </label>
                                        </div>
                                    </div>
                                    <?php
                                    if (isset($templateInfo->template_map->body_params)) {
                                        $body_params = $templateInfo->template_map->body_params;
                                    }
                                    ?>
                                    <div class="row">
                                        <?php for ($i = 0; $i < $templateInfo->body_params_count; $i++) { ?>
                                        <div class="col-md-4 col-xs-6">
                                            <x-form.input name="body_params_key[]" label="key" value="{{ ($i+1) }}" readonly />
                                            <!--											--><?php //echo render_input('body_params[' . $i . '][key]', __('key'), '{{' . $i . '}}', 'text', ['readonly' => 'readonly']); ?>
                                        </div>
                                        <div class="col-md-8 col-xs-6">
                                            <x-form.autoComplate name="body_params[]" label="value" value="{{$body_params[$i] ?? ''}}"
                                                                 class="body_param_text mentionable" id="{{'body_params'.$i}}" :mergeFields="getMergeFields()" />
                                            <!--                                        --><?php //echo render_input('body_params[' . $i . '][value]', __('value'), $body_params[$i]->value ?? '', 'text', [], [], '', 'body_param_text mentionable'); ?>
                                        </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

                    <?php if ($templateInfo->footer_params_count > 0) { ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="panel_s">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="request_url" class="control-label">
                                                <i class="fa fa-question-circle" data-toggle="tooltip" data-title="<?php echo __('tootltip_template_footer'); ?>" data-original-title="" title=""></i>
                                                <b><?php echo __('Template Footer Params'); ?></b>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <?php
                                        if (isset($templateInfo->template_map->footer_params)) {
                                            $footer_params = $templateInfo->template_map->footer_params;
                                        }
                                        ?>
                                        <?php for ($i = 0; $i < $templateInfo->footer_params_count; $i++) { ?>
                                        <div class="col-md-4 col-xs-6">
                                            <x-form.input name="footer_params_key[]" label="key" value="{{ $i }}" readonly />
                                        </div>
                                        <div class="col-md-8 col-xs-6">
                                            <x-form.autoComplate name="footer_params[]" label="value" value="{{$footer_params[$i]->value ?? ''}}"
                                                                 class="footer_param_text mentionable" id="{{'footer_params'.$i}}" :mergeFields="getMergeFields()" />
                                        </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

                    @if(!empty($templateInfo->buttons_data))
                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel_s">
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for="request_url" class="control-label">
                                                    <i class="fa fa-question-circle" data-toggle="tooltip" data-title="<?php echo __('tootltip_template_footer'); ?>" data-original-title="" title=""></i>
                                                    <b><?php echo __('Template Buttons Params'); ?></b>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="row">
                                            @if (isset($templateInfo->template_map->button_params))
                                            <?php $button_params = $templateInfo->template_map->button_params; ?>
                                            @endif

{{--                                            @dd(count($templateInfo->buttons_data))--}}
                                            <?php $buttons = $templateInfo->buttons_data['buttons']; ?>

                                            @for($i=0;$i<count($buttons);$i++)
{{--                                                @if($button[$i]['type']==='URL')--}}
                                                    <div class="col-md-4 col-xs-6">
                                                        <input type="hidden" name="button_params[{{$i}}][type]" value="{{ strtolower($buttons[$i]['type']) }}">
                                                        <x-form.input name="" label="key" value="{{ $buttons[$i]['url'] }}" readonly />
                                                    </div>
                                                    <div class="col-md-8 col-xs-6">
                                                        <x-form.input name="button_params[{{$i}}][value]" label="value" value="{{$button_params[$i]['value'] ?? ''}}"
                                                                             class="button_params mentionable" id="{{'button_params'.$i}}"  />
                                                    </div>
{{--                                                @endif--}}
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel_s">
                                    <div class="panel-body">
                                        <div class="row px-3">
                                            <x-form.checkbox name="active" checked="{{$templateInfo->template_map->active??1}}"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                </div>
            </div>
        </div>
    </div>
@endif


