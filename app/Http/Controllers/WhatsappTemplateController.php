<?php

namespace App\Http\Controllers;

use App\Models\WhatsappTemplate;
use App\Models\WhatsappTemplatesMapping;
use App\Repositories\Whatsapp\IWhatsappRepository;
use App\Repositories\WhatsappMapping\IWhatsappMappingRepository;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WhatsappTemplateController extends Controller
{
    private IWhatsappRepository $whatsappRepo;
    private IWhatsappMappingRepository $whatsappMappingRepo;

    public function __construct(IWhatsappRepository $whatsappRepo, IWhatsappMappingRepository $whatsappMappingRepo)
    {
        $this->whatsappRepo = $whatsappRepo;
        $this->whatsappMappingRepo = $whatsappMappingRepo;
    }

    public function index()
    {
//        $mapping          = $this->whatsappRepo->getWithBaseTemplate(['template_id'=>33]);
//        return $mapping;
        $templates=$this->whatsappRepo->paginate();
        return view('backend.whatsapp.index',compact('templates'));
    }

    public function refresh()
    {
        \Helper::refreshWhatsappTemplates();
        return to_route('whatsapp.index');
    }
    public function indexTemplatesMapping()
    {
        $templates_mapping=$this->whatsappMappingRepo->withoutScopes('active')->paginate();
//        $templates=WhatsappTemplatesMapping::with('template')->first();
//        return $templates_mapping->first()->template->template_name;
        return view('backend.whatsapp.template_mapping',compact('templates_mapping'));
    }

    public function create($id=null)
    {
        $templateInfo=($id)?$this->whatsappRepo->getTemplateWithMapping(['id'=>$id])->first():null;
//        $templateInfo=(!is_null($id))?$templateInfo=\Helper::getWhatsAppTemplate(['id'=>$id]):null;
//        return $templateInfo;
        return view('backend.whatsapp.add_template_mapping',compact('templateInfo'));
    }

    public function ajaxTemplateMapping(Request $request)
    {
        if ($request->ajax()) {
            $mapping_data['templateInfo']          = $this->whatsappRepo->without('template_map')->getById($request->template_id);
//            return $mapping_data;
//            $mapping_data['templateInfo']          = $this->whatsappRepo->getById($request->template_id);
//            $mapping_data['mapping']          = $this->whatsappMappingRepo->getWithBaseTemplate(['template_id'=>$request->template_id]);
            if (empty($mapping_data['templateInfo']->header_data_format) || 'TEXT' == $mapping_data['templateInfo']->header_data_format || 'DOCUMENT' == $mapping_data['templateInfo']->header_data_format) {
                return response()->view('backend.whatsapp.mapping_form',$mapping_data);
            } else {
                echo "<div class='alert alert-danger'> Currently <strong>" . ucwords(strtolower($mapping_data['templateInfo']->header_data_format)) . '</strong> template type is not supported!</div>';
            }
        }
    }

    public function store(Request $request)
    {
        $request->mergeIfMissing(['active'=>0]);
        $map_info=$request->all();
//        return $map_info;
        $model=$this->whatsappMappingRepo->updateOrCreate(['template_id'   => $map_info['template_id']],$map_info);
//        WhatsappTemplatesMapping::updateOrCreate(
//            ['template_id'   => $map_info['template_id']],
//            $map_info
//        );
        if ($model) {
            request()->session()->flash('success', 'Successfully saved');
        } else {
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return to_route('whatsapp.mapping');
    }

    public function destory(WhatsappTemplatesMapping $mapping)
    {
        $status = $mapping->delete();
        if ($status) {
            request()->session()->flash('success', 'Successfully deleted');
        } else {
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return to_route('whatsapp.mapping');
    }


}
