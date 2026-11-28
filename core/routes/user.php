<?php

use Illuminate\Support\Facades\Route;

Route::namespace('User\Auth')->name('user.')->group(function () {

    Route::middleware('guest')->group(function(){
        Route::controller('LoginController')->group(function(){
            Route::get('/login', 'showLoginForm')->name('login');
            Route::post('/login', 'login');
            Route::get('logout', 'logout')->middleware('auth')->withoutMiddleware('guest')->name('logout');
        });

        Route::controller('RegisterController')->middleware(['guest'])->group(function(){
            Route::get('register', 'showRegistrationForm')->name('register');
            Route::post('register', 'register');
            Route::post('check-user', 'checkUser')->name('checkUser')->withoutMiddleware('guest');
        });

        Route::controller('ForgotPasswordController')->prefix('password')->name('password.')->group(function(){
            Route::get('reset', 'showLinkRequestForm')->name('request');
            Route::post('email', 'sendResetCodeEmail')->name('email');
            Route::get('code-verify', 'codeVerify')->name('code.verify');
            Route::post('verify-code', 'verifyCode')->name('verify.code');
        });

        Route::controller('ResetPasswordController')->group(function(){
            Route::post('password/reset', 'reset')->name('password.update');
            Route::get('password/reset/{token}', 'showResetForm')->name('password.reset');
        });

        Route::controller('SocialiteController')->group(function () {
            Route::get('social-login/{provider}', 'socialLogin')->name('social.login');
            Route::get('social-login/callback/{provider}', 'callback')->name('social.login.callback');
        });
    });

});

Route::middleware('auth')->name('user.')->group(function () {

    Route::get('user-data', 'User\UserController@userData')->name('data');
    Route::post('user-data-submit', 'User\UserController@userDataSubmit')->name('data.submit');

    //authorization
    Route::middleware('registration.complete')->namespace('User')->controller('AuthorizationController')->group(function(){
        Route::get('authorization', 'authorizeForm')->name('authorization');
        Route::get('resend-verify/{type}', 'sendVerifyCode')->name('send.verify.code');
        Route::post('verify-email', 'emailVerification')->name('verify.email');
        Route::post('verify-mobile', 'mobileVerification')->name('verify.mobile');
        Route::post('verify-g2fa', 'g2faVerification')->name('2fa.verify');
    });

    Route::middleware(['check.status','registration.complete'])->group(function () {

        // ToolsByDcx Flow Extension — Website bridge endpoints (called by site-bridge.js via page JS)
        Route::prefix('flow')->name('flow.bridge.')->controller('FlowBridgeController')->namespace('User')->group(function () {
            Route::get('status', 'status')->name('status');
            Route::post('pair-challenge', 'pairChallenge')->name('pair.challenge');
        });
        Route::namespace('User')->group(function () {
            // Unified Browser Extensions (Social Cookie Access + Google Flow)
            Route::get('extensions', 'ExtensionsController@index')->name('extensions');
            Route::post('extensions/pair', 'ExtensionsController@pair')->middleware('throttle:5,1')->name('extensions.pair');
            Route::post('extensions/revoke', 'ExtensionsController@revoke')->name('extensions.revoke');

            Route::get('flow-extension', function() {
                return redirect()->route('user.extensions');
            })->name('flow-extension');
            Route::post('flow-extension/pair', 'ExtensionsController@pair')->middleware('throttle:5,1')->name('flow-extension.pair');
            Route::post('flow-extension/revoke', 'ExtensionsController@revoke')->name('flow-extension.revoke');

            Route::controller('UserController')->group(function(){
                Route::get('dashboard', 'home')->name('home');
                Route::get('gemini', 'gemini')->name('gemini');
                Route::get('chat-history', 'chatHistory')->name('chat.history');
                Route::get('chat-history/{chat_id}/archive', 'chatArchive')->name('chat.history.archive.view');
                Route::post('chat-history/share', 'shareChatHistory')->name('chat.history.share');
                Route::post('chat-history/delete', 'deleteChatHistory')->name('chat.history.delete');
                Route::post('plan/subscribe/{id}', 'subscribePlan')->name('plan.subscribe');
                Route::get('download-attachments/{file_hash}', 'downloadAttachment')->name('download.attachment');

                //2FA
                Route::get('twofactor', 'show2faForm')->name('twofactor');
                Route::post('twofactor/enable', 'create2fa')->name('twofactor.enable');
                Route::post('twofactor/disable', 'disable2fa')->name('twofactor.disable');

                //KYC
                Route::get('kyc-form','kycForm')->name('kyc.form');
                Route::get('kyc-data','kycData')->name('kyc.data');
                Route::post('kyc-submit','kycSubmit')->name('kyc.submit');

                //Report
                Route::any('deposit/history', 'depositHistory')->name('deposit.history');
                Route::get('transactions','transactions')->name('transactions');

                Route::post('add-device-token','addDeviceToken')->name('add.device.token');

                 //accounts payment deposit
                 Route::post('direct-payment','directPayment')->name('direct.payment');
                 Route::post('/report', 'report')->name('report');
            });

            // Server-side OpenRadio Text-to-Speech proxy
            Route::controller('TextToSpeechController')->prefix('tts')->name('tts.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/studio-data', 'studioData')->middleware('throttle:30,1')->name('studio.data');
                Route::get('/library', 'library')->name('library');
                Route::get('/voice-cloning', 'cloning')->name('cloning');
                Route::get('/voices', 'voices')->middleware('throttle:30,1')->name('voices');
                Route::get('/clones', 'clones')->middleware('throttle:30,1')->name('clones');
                Route::post('/clone', 'createClone')->middleware('throttle:5,1')->name('clone.create');
                Route::delete('/clones/{clone}', 'deleteClone')->middleware('throttle:20,1')->name('clone.delete');
                Route::get('/history', 'history')->name('history');
                Route::get('/audio/{audio}', 'audio')->name('audio');
                Route::post('/persist', 'persist')->middleware('throttle:20,1')->name('persist');
                Route::post('/generate', 'generate')->middleware('throttle:20,1')->name('generate');
                Route::get('/task/{task}', 'task')->middleware('throttle:60,1')->name('task');
            });

            Route::controller(\App\Http\Controllers\User\DubbingController::class)
                ->prefix('tts/dubbing')->group(function () {
                    Route::get('/', 'index')->name('tts.dubbing');
                    Route::post('/', 'store')->middleware('throttle:2,1')->name('tts.dubbing.store');
                    Route::post('/chunks', 'chunk')->middleware('throttle:120,1')->name('tts.dubbing.chunk');
                    Route::post('/start', 'start')->middleware('throttle:10,1')->name('tts.dubbing.start');
                    Route::get('/status', 'status')->middleware('throttle:30,1')->name('tts.dubbing.status');
                    Route::get('/media/{format}', 'media')->whereIn('format', ['audio', 'video'])->middleware('throttle:60,1')->name('tts.dubbing.media');
                });

            // Server-side AI Music generation proxy (shares the encrypted
            // OpenRadio configuration and assigned TTS access permission).
            Route::controller('MusicController')->prefix('music')->name('music.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/studio-data', 'studioData')->middleware('throttle:30,1')->name('studio.data');
                Route::get('/history', 'history')->name('history');
                Route::post('/generate', 'generate')->middleware('throttle:5,1')->name('generate');
                Route::get('/task/{generation}', 'task')->middleware('throttle:60,1')->name('task');
                Route::get('/audio/{generation}', 'audio')->name('audio');
                Route::delete('/history/{generation}', 'delete')->middleware('throttle:20,1')->name('delete');
            });

            Route::controller('MusicController')->prefix('sound-effects')->name('sound-effects.')->group(function () {
                Route::get('/', 'effects')->name('index');
                Route::post('/generate', 'generateEffect')->middleware('throttle:5,1')->name('generate');
            });

            Route::controller('MusicController')->prefix('dialogue')->name('dialogue.')->group(function () {
                Route::get('/', 'dialogue')->name('index');
                Route::post('/generate', 'generateDialogue')->middleware('throttle:5,1')->name('generate');
            });

            Route::controller('MusicController')->group(function () {
                Route::get('/audiobooks', 'audiobooks')->name('audiobooks.index');
                Route::post('/audiobooks/generate', 'generateChapter')->middleware('throttle:4,1')->name('audiobooks.generate');
                Route::get('/audio-isolation', 'isolation')->name('isolation.index');
                Route::post('/audio-isolation/generate', 'isolateAudio')->middleware('throttle:3,1')->name('isolation.generate');
            });

            //Profile setting
            Route::controller('ProfileController')->group(function(){
                Route::get('general-profile', 'generalProfile')->name('general.profile');
                Route::get('profile-setting', 'profile')->name('profile.setting');
                Route::post('profile-setting', 'submitProfile');
                Route::get('change-password', 'changePassword')->name('change.password');
                Route::post('change-password', 'submitPassword');

                Route::get('social-profile','socialProfile')->name('social.profile');
                Route::post('social-profile','socialProfilePost')->name('social.profile');
                Route::get('notification-permission','notificationPermission')->name('notification.permission');
                Route::post('notification-permission','notificationPermissionPost')->name('notification.permission');
            });


            // Withdraw
            Route::controller('WithdrawController')->prefix('withdraw')->name('withdraw')->group(function(){
                Route::middleware('kyc')->group(function(){
                    Route::get('/', 'withdrawMoney');
                    Route::post('/', 'withdrawStore')->name('.money');
                    Route::get('preview', 'withdrawPreview')->name('.preview');
                    Route::post('preview', 'withdrawSubmit')->name('.submit');
                });
                Route::get('history', 'withdrawLog')->name('.history');
            });

             // Account Listing
             Route::controller('AccountListingController')->prefix('account-listing')->name('account.listing.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/purchase', 'purchaseAccount')->name('purchase');
                Route::get('/purchase/{id}', 'purchaseAccountDetails')->name('purchase.details');
                Route::get('/social-media-category/{id?}/{false?}', 'socialMediaCategory')->name('social.media.category');
                Route::post('/social-media-category/{id?}', 'socialMediaCategoryStore')->name('social.media.category.store');
                Route::get('/bidding-information/{id}', 'biddingInfo')->name('bidding.info');
                Route::post('/bidding-info/{id}', 'biddingInfoStore')->name('bidding.info.store');
                Route::get('/url-description/{id}', 'urlDescription')->name('url.description');
                Route::post('/url-description/{id}', 'urlDescriptionStore')->name('url.description.store');
                Route::get('/account-information/{id}', 'accountInfo')->name('account.info');
                Route::post('/account-information/{id}', 'accountInfoStore')->name('account.info.store');
                Route::get('/account-credential/{id}', 'accountCredentials')->name('account.credential');
                Route::post('/account-credential/{id}', 'accountCredentialsStore')->name('account.credential.store');
                Route::get('/thumbnail-image/{id}', 'thumbnailImage')->name('thumbnail.image');
                Route::post('/thumbnail-image/{id}', 'thumbnailImageStore')->name('thumbnail.image.store');
                Route::get('/publish/{id?}', 'publish')->name('publish');
                Route::post('/publish/{id}', 'publishStore')->name('publish.store');
                Route::post('/status/{id}', 'status')->name('status');
                Route::post('/delete/{id}', 'delete')->name('delete');

                Route::get('/bids/{id}', 'bid')->name('bid');
                Route::get('/my-bids', 'myBid')->name('my.bid');
                Route::post('/cancel-bid/{id}', 'cancelBid')->name('cancel.bid');
            });
        });

        // Payment
        Route::prefix('deposit')->name('deposit.')->controller('Gateway\PaymentController')->group(function(){
            Route::any('/', 'deposit')->name('index');
            Route::post('insert', 'depositInsert')->name('insert');
            Route::get('confirm', 'depositConfirm')->name('confirm');
            Route::get('manual', 'manualDepositConfirm')->name('manual.confirm');
            Route::post('manual', 'manualDepositUpdate')->name('manual.update');
        });
    });
});
