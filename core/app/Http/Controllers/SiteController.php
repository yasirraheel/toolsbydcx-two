<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Page;
use App\Models\Category;
use App\Models\Frontend;
use App\Models\HomepageDesign;
use App\Models\Language;
use App\Constants\Status;
use App\Models\Subscriber;
use App\Models\SocialMedia;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\AccountListing;
use App\Models\SupportMessage;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\Cookie;


class SiteController extends Controller
{
    public function downloadExtension($filename = null)
    {
        if (!auth()->check() && !auth('admin')->check()) {
            $notify[] = ['error', 'Please login to download extensions.'];
            return redirect()->route('user.login')->withNotify($notify);
        }

        $directory = storage_path('app/public/extension');
        $filePath = null;
        $downloadName = null;

        $type = request()->query('type');
        $lowerName = strtolower((string) $filename);

        $isSocial = $type === 'social' || str_contains($lowerName, 'social') || str_contains($lowerName, 'toolsbydcx-ext') || $lowerName === 'ext';
        $isFlow = $type === 'flow' || str_contains($lowerName, 'flow');
        $isKiwi = $type === 'kiwi' || str_contains($lowerName, 'kiwi') || str_ends_with($lowerName, '.apk') || str_ends_with($lowerName, '.xapk');

        if ($isSocial) {
            $history = \App\Models\ExtensionHistory::where('type', 'social')->where('is_current', true)->first()
                     ?: \App\Models\ExtensionHistory::where('type', 'social')->orderByDesc('id')->first();
            if ($history && file_exists($directory . '/' . $history->filename)) {
                $filePath = $directory . '/' . $history->filename;
                $downloadName = $history->filename;
            } elseif (file_exists($directory . '/toolsbydcx-ext.zip')) {
                $filePath = $directory . '/toolsbydcx-ext.zip';
                $downloadName = 'toolsbydcx-ext.zip';
            } elseif (file_exists($directory . '/toolsbydcx-ext-v2.3.4.zip')) {
                $filePath = $directory . '/toolsbydcx-ext-v2.3.4.zip';
                $downloadName = 'toolsbydcx-ext.zip';
            } else {
                $candidates = glob($directory . '/toolsbydcx-ext*.zip');
                if (!empty($candidates)) {
                    usort($candidates, fn($a, $b) => filemtime($b) - filemtime($a));
                    $filePath = $candidates[0];
                    $downloadName = 'toolsbydcx-ext.zip';
                }
            }
        } elseif ($isFlow) {
            $history = \App\Models\ExtensionHistory::where('type', 'flow')->where('is_current', true)->first()
                     ?: \App\Models\ExtensionHistory::where('type', 'flow')->orderByDesc('id')->first();
            if ($history && file_exists($directory . '/' . $history->filename)) {
                $filePath = $directory . '/' . $history->filename;
                $downloadName = $history->filename;
            } elseif (file_exists($directory . '/toolsbydcx-flow-v1.0.3.zip')) {
                $filePath = $directory . '/toolsbydcx-flow-v1.0.3.zip';
                $downloadName = 'toolsbydcx-flow-v1.0.3.zip';
            } elseif (file_exists(public_path('toolsbydcx-flow.zip'))) {
                $filePath = public_path('toolsbydcx-flow.zip');
                $downloadName = 'toolsbydcx-flow.zip';
            }
        } elseif ($isKiwi) {
            $history = \App\Models\ExtensionHistory::where('type', 'kiwi')->where('is_current', true)->first()
                     ?: \App\Models\ExtensionHistory::where('type', 'kiwi')->orderByDesc('id')->first();
            if ($history && file_exists($directory . '/' . $history->filename)) {
                $filePath = $directory . '/' . $history->filename;
                $downloadName = $history->filename;
            } else {
                foreach (['kiwi-browser.apk', 'kiwi-browser.xapk'] as $candidate) {
                    if (file_exists($directory . '/' . $candidate)) {
                        $filePath = $directory . '/' . $candidate;
                        $downloadName = $candidate;
                        break;
                    }
                }
            }
        } elseif ($filename) {
            $candidate = $directory . '/' . basename($filename);
            if (file_exists($candidate)) {
                $filePath = $candidate;
                $downloadName = basename($filename);
            }
        }

        // Generic fallback if not resolved yet
        if (!$filePath && !$isKiwi) {
            $history = \App\Models\ExtensionHistory::where('is_current', true)->first()
                     ?: \App\Models\ExtensionHistory::orderByDesc('id')->first();
            if ($history && file_exists($directory . '/' . $history->filename)) {
                $filePath = $directory . '/' . $history->filename;
                $downloadName = $history->filename;
            }
        }

        if (!$filePath && !$isKiwi && is_dir($directory)) {
            $files = scandir($directory);
            $latestTime = 0;
            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'zip' && !str_starts_with($file, 'temp_')) {
                    $fp = $directory . '/' . $file;
                    $mtime = filemtime($fp);
                    if ($mtime > $latestTime) {
                        $latestTime = $mtime;
                        $filePath = $fp;
                        $downloadName = $file;
                    }
                }
            }
        }

        if ($filePath && file_exists($filePath)) {
            $downloadName = $downloadName ?: basename($filePath);
            return response()->download($filePath, $downloadName, [
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma'        => 'no-cache',
                'Expires'       => '0',
            ]);
        }

        $notify[] = ['error', 'Extension file not found.'];
        return back()->withNotify($notify);
    }

    public function index(){
        $reference = @$_GET['reference'];
        if ($reference) {
            session()->put('reference', $reference);
        }

        $pageTitle = 'Home';
        // The public catalog contains enabled plans only; disabled plans stay
        // visible in admin for management but are intentionally hidden here.
        $plans = \App\Models\Plan::active()
            ->where('frontend_visible', true)
            ->with('platforms')
            ->latest()
            ->get();
        $sections = Page::where('tempname',activeTemplate())->where('slug','/')->first();
        $seoContents = @$sections->seo_content;
        $seoImage = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        if (activeTemplateName() === 'basic') {
            $design = HomepageDesign::settings(HomepageDesign::record());
            if ($design['published']) {
                $museHomepage = HomepageDesign::viewData($design, $plans);
                return view('Template::home-muse', compact('museHomepage', 'seoContents', 'seoImage'));
            }
        }

        return view('Template::home', compact('pageTitle','plans','sections','seoContents','seoImage'));
    }

    public function pages($slug)
    {
        $page = Page::where('tempname',activeTemplate())->where('slug',$slug)->firstOrFail();
        $pageTitle = $page->name;
        $sections = $page->secs;
        $seoContents = $page->seo_content;
        $seoImage = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        return view('Template::pages', compact('pageTitle','sections','seoContents','seoImage'));
    }

    public function contact()
    {
        $pageTitle = "Contact Us";
        $user = auth()->user();
        $sections = Page::where('tempname',activeTemplate())->where('slug','contact')->first();
        $seoContents = $sections->seo_content;
        $seoImage = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        return view('Template::contact',compact('pageTitle','user','sections','seoContents','seoImage'));
    }

    public function plans()
    {
        $pageTitle = "Subscription Plans";
        $plans = \App\Models\Plan::active()
            ->where('frontend_visible', true)
            ->with('platforms')
            ->latest()
            ->get();
        return view('Template::plans', compact('pageTitle', 'plans'));
    }


    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'subject' => 'required|string|max:255',
            'message' => 'required',
        ]);

        $request->session()->regenerateToken();

        if(!verifyCaptcha()){
            $notify[] = ['error','Invalid captcha provided'];
            return back()->withNotify($notify);
        }

        $random = getNumber();

        $ticket = new SupportTicket();
        $ticket->user_id = auth()->id() ?? 0;
        $ticket->name = $request->name;
        $ticket->email = $request->email;
        $ticket->priority = Status::PRIORITY_MEDIUM;


        $ticket->ticket = $random;
        $ticket->subject = $request->subject;
        $ticket->last_reply = Carbon::now();
        $ticket->status = Status::TICKET_OPEN;
        $ticket->save();

        $adminNotification = new AdminNotification();
        $adminNotification->user_id = auth()->user() ? auth()->user()->id : 0;
        $adminNotification->title = 'A new contact message has been submitted';
        $adminNotification->click_url = urlPath('admin.ticket.view',$ticket->id);
        $adminNotification->save();

        $message = new SupportMessage();
        $message->support_ticket_id = $ticket->id;
        $message->message = $request->message;
        $message->save();

        $notify[] = ['success', 'Ticket created successfully!'];

        return to_route('ticket.view', [$ticket->ticket])->withNotify($notify);
    }

    public function policyPages($slug)
    {
        $policy = Frontend::where('slug',$slug)->where('data_keys','policy_pages.element')->firstOrFail();
        $pageTitle = $policy->data_values->title;
        $seoContents = $policy->seo_content;
        $seoImage = @$seoContents->image ? frontendImage('policy_pages',$seoContents->image,getFileSize('seo'),true) : null;
        return view('Template::policy',compact('policy','pageTitle','seoContents','seoImage'));
    }

    public function changeLanguage($lang = null)
    {
        $language = Language::where('code', $lang)->first();
        if (!$language) $lang = 'en';
        session()->put('lang', $lang);
        return back();
    }


    public function subscribe(Request $request)
    {
        $rules = [
            'email' => 'required|email|unique:subscribers,email',
        ];
        $message = [
            "email.unique" => 'You have already subscribed',
        ];
        $validator = validator()->make($request->all(), $rules, $message);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->getMessages()]);
        }

        $subscribe        = new Subscriber();
        $subscribe->email = $request->email;
        $subscribe->save();

        return response()->json(['success' => true, 'message' => 'Thanks for subscribe']);
    }

    public function blogs()
    {
        $pageTitle   = "Blogs";
        $general = gs();
        $blogElements = Frontend::where('data_keys', 'blog.element')->where('tempname', $general->active_template)->latest('id')->paginate(getPaginate(12));
        $sections     = Page::where('tempname', activeTemplate())->where('slug', 'blog')->first();
        $seoContents = $sections->seo_content;
        $seoImage = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        return view('Template::blogs', compact('pageTitle', 'blogElements', 'sections','seoContents','seoImage'));
    }

    public function blogDetails($slug){
        $blog = Frontend::where('slug',$slug)->where('data_keys','blog.element')->first();
        $latests = Frontend::where('data_keys', 'blog.element')->where('id', '!=', $blog->id)->where('tempname', activeTemplateName())->orderBy('id', 'desc')->limit(10)->get();
        $pageTitle = 'Blog Details';
        $seoContents = $blog->seo_content;
        $seoImage = @$seoContents->image ? frontendImage('blog',$seoContents->image,getFileSize('seo'),true) : null;
        return view('Template::blog_details',compact('blog','pageTitle','latests','seoContents','seoImage'));
    }


    public function buyAccounts(Request $request)
    {
        $pageTitle = 'Available Platforms';

        // Simply fetch all platforms and count their active accounts
        $platforms = SocialMedia::active()
            ->withCount(['accountListing' => function($q) {
                $q->where('status', Status::LISTING_ACTIVE);
            }])
            ->having('account_listing_count', '>', 0)
            ->paginate(getPaginate(12));

        $sections = Page::where('tempname', activeTemplate())->where('slug', 'buy-accounts')->first();
        $seoContents = $sections ? $sections->seo_content : null;
        $seoImage = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;

        return view('Template::buy_account', compact('pageTitle', 'sections', 'platforms', 'seoContents', 'seoImage'));
    }


    public function cookieAccept(){
        Cookie::queue('gdpr_cookie',gs('site_name') , 43200);
    }

    public function cookiePolicy(){
        $cookieContent = Frontend::where('data_keys','cookie.data')->first();
        abort_if($cookieContent->data_values->status != Status::ENABLE,404);
        $pageTitle = 'Cookie Policy';
        $cookie = Frontend::where('data_keys','cookie.data')->first();
        return view('Template::cookie',compact('pageTitle','cookie'));
    }

    public function placeholderImage($size = null){
        $imgWidth = explode('x',$size)[0];
        $imgHeight = explode('x',$size)[1];
        $text = $imgWidth . '×' . $imgHeight;
        $fontFile = realpath('assets/font/solaimanLipi_bold.ttf');
        $fontSize = round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if($imgHeight < 100 && $fontSize > 30){
            $fontSize = 30;
        }

        $image     = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 100, 100, 100);
        $bgFill    = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $bgFill);
        $textBox = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth  = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX      = ($imgWidth - $textWidth) / 2;
        $textY      = ($imgHeight + $textHeight) / 2;
        header('Content-Type: image/jpeg');
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
        imagejpeg($image);
        imagedestroy($image);
    }

    public function maintenance()
    {
        $pageTitle = 'Maintenance Mode';
        if(gs('maintenance_mode') == Status::DISABLE){
            return to_route('home');
        }
        $maintenance = Frontend::where('data_keys','maintenance.data')->first();
        return view('Template::maintenance',compact('pageTitle','maintenance'));
    }

    public function edgeOnly()
    {
        $pageTitle = 'Microsoft Edge or Kiwi Browser Required';
        return view('Template::edge_only', compact('pageTitle'));
    }

}

