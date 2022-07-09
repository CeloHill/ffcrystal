<div class="plog">
    <div class="background-login" style="background-image:url(<?=$this->getSite('url')?>resources/images/login/login-background-<?=mt_rand(1,9);?>.jpg)">
        <div class="particulas" id="particles-js">

        <canvas class="particles-js-canvas-el" width="1903" height="850" style="width: 100%; height: 100%;"></canvas></div>        
    </div>
    <div class="col-12">
        <div class="container">
            <div class="row justify-content-center linha-form">
                <div class="col-xl-4 col-lg-6 col-md-10 col-sm-12 align-self-center">
                    <div class="bloco-login">
                        <?php if(defined('AREA_COMMUNITY') && (AREA_COMMUNITY == 'login')){?>

                        <?php if($estado == 'usuario' || $estado == 'ativo' || empty($estado)){?>  

                            <article class="bloco-registro-login-cl registro" id="login-screen">
                                <div class="bloco-interno">
                                                                    <div class="loading-in-form-block">
                                    <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
                                </div>
                                    <header>
                                        <h3>Login</h3>
                                    </header>
                                    <?php if($estado == 'ativo'){?>
                                    <div class="conta-ativada">Sua conta foi ativada!</div>
                                    <?php }?>
                                    <?php if($estado == 'usuario'){?>
                                    <div class="conta-ativada">Sua conta não possui um nome de usuário. Faça login através do google novamente e cadastre um nome de usuário.</div>
                                    <?php }?>
                                    
                                    <div class="mensagem" id="mensagem-login" style="display:none"></div>
                                    <div class="form">
                                        <div class="bloco-form">
                                            <label>Usuário</label>
                                            <input type="text" name="login" id="inputUsername-login" maxlength="20" required>
                                            <span class="user-to-login-box">
                                                <span class="username"></span>
                                                <i class="bi bi-x icone-close"></i>
                                            </span>

                                            <div id="mensagem-username-log" class="alerta"></div>
                                        </div>
                                        <div class="bloco-form">
                                            <label>Senha</label>
                                            <input type="password" id="inputPassword-login" name="senha">
                                            <div id="mensagem-password-log" class="alerta"></div>
                                            <label style="padding-top: 6px;"><a href="<?=$this->getSite('url')?>login/recuperar/">Recuperar Senha</a></label>
                                        </div>
                                        <div class="bloco-form" style="padding-bottom: 0; border-bottom: 0;">
                                            <button class="bt-enviar" id="bt-login">Login</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="login-externo" id="custom-bt-login">
                                    <span class="login-externo-google">Login com conta da Google</span>
                                </div>
                            </article>

                        <?php } if($estado == 'recuperar' || $estado == 'recuperado'){?> 

                            <article class="bloco-registro-login-cl registro" id="recover-screen">
                                <div class="bloco-interno">
                                                                    <div class="loading-in-form-block">
                                    <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
                                </div>
                                    <header>
                                        <h3>Recuperar Senha</h3>
                                    </header>
                                    <?php if($estado == 'recuperado'){?>
                                    <div class="conta-ativada">Um email com link para redefinição de senha foi enviado para seu email de cadastro.</div>
                                    <?php }?>
                                    <div class="form">
                                        <div class="bloco-form">
                                            <label>Nome de usuário ou E-mail.</label>
                                            <input type="text" name="login" id="inputUsernameEmail-recover" maxlength="20" required>
                                            <div id="mensagem-usernameemail-recover" class="alerta"></div>
                                            <div class="conta-info" id="mensagem-recovery" style="display: none;">Se encontrarmos um usuário com estes dados em nossa base, encaminharemos um link de recuperação para o email.</div>
                                        </div>
                                        <div class="bloco-form" style="padding-bottom: 0; border-bottom: 0;">
                                            <button class="bt-enviar" id="bt-recover">Recuperar</button>
                                        </div>
                                    </div>
                                </div>
                            </article>

                        <?php } if($estado == 'redefinir' || $estado == 'redefinido'){?> 

                            <article class="bloco-registro-login-cl registro" id="redefine-screen">
                                <div class="bloco-interno">
                                                                    <div class="loading-in-form-block">
                                    <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
                                </div>
                                    <header>
                                        <h3>Redefinir Senha</h3>
                                    </header>
                                    <?php if($estado == 'redefinido'){?>
                                    <div class="conta-ativada">Nova senha cadastrada com sucesso</div>
                                    <?php }?>
                                    <div class="form">
                                        <div class="bloco-form">
                                            <label>Nova Senha</label>
                                            <input type="hidden" name="code" id="inputCode-redefine" value="<?php echo $code?>">
                                            <input type="password" name="login" id="inputPassword-redefine" required>
                                            <div id="mensagem-password-redefine" class="alerta"></div>
                                        </div>
                                        <div class="bloco-form" style="padding-bottom: 0; border-bottom: 0;">
                                            <button class="bt-enviar" id="bt-redefine">Redefinir</button>
                                        </div>
                                    </div>
                                </div>
                            </article>

                        <?php }}elseif(defined('AREA_COMMUNITY') && (AREA_COMMUNITY == 'registro')){?>

                            <article class="bloco-registro-login-cl registro" id="register-screen">
                                <div class="bloco-interno">
                                                                    <div class="loading-in-form-block">
                                    <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
                                </div>
                                    <header>
                                        <h3>Cadastro</h3>
                                    </header>
                                    <div class="mensagem" id="mensagem-login" style="display:none"></div>
                                    <div class="form">
                                        <div class="bloco-form">
                                            <label>
                                                Usuário
                                                <div class="descricao">Utilize apenas letras e números.</div>
                                            </label>
                                            <input type="text" name="usuario" id="inputUsernameReg" maxlength="20" required="">
                                            <div id="mensagem-username-reg" class="alerta"></div>
                                        </div>
                                        <div class="bloco-form">
                                            <label>
                                                E-Mail
                                                <div class="descricao">Necessário para ativar sua conta.</div>
                                            </label>
                                            <input type="text" name="email" id="inputEmailReg" required="">
                                            <div id="mensagem-email-reg" class="alerta"></div>
                                        </div>
                                        <div class="bloco-form">
                                            <label>
                                                Senha
                                                <div class="descricao">A Senha deve conter no mínimo 8 digítos. Deve ter pelo menos um número e uma letra.</div>
                                            </label>
                                            <input type="password" id="inputPasswordReg" name="senha">
                                            <div id="mensagem-password-reg" class="alerta"></div>
                                        </div>
                                        <div class="bloco-form" style="padding-bottom: 0; border-bottom: 0;">
                                            <button class="bt-enviar" id="bt-registrar">Registrar</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="login-externo" id="custom-bt-login">
                                    <a class="login-externo-google" href="#">Registrar com conta da Google</a>
                                </div>
                            </article>
                        <?php }?>

                        <article class="bloco-registro-login-cl registro" id="username-screen">
                            <div class="bloco-interno">
                                                                <div class="loading-in-form-block">
                                    <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
                                </div>
                                <header>
                                    <h3>Nome de Usuário</h3>
                                </header>
                                <div class="form">
                                    <div class="bloco-form">
                                        <label>
                                            Usuário
                                            <div class="descricao">Utilize apenas letras, números e underline.</div>
                                        </label>
                                        <input type="text" name="usuario" id="inputUsername" maxlength="20" required>
                                        <div id="mensagem-username" class="alerta"></div>
                                    </div>
                                    <div class="bloco-form" style="padding-bottom: 0; border-bottom: 0;">
                                        <button class="bt-enviar" id="bt-finalizar">Finalizar</button>
                                    </div>
                                </div>
                            </div>
                        </article>

                        <article class="bloco-registro-login-cl registro" id="activation-screen">
                            <div class="bloco-interno">
                                                                <div class="loading-in-form-block">
                                    <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
                                </div>
                                <header>
                                    <h3>Ativação</h3>
                                </header>
                                <div class="form">
                                    <div class="bloco-form">
                                        <label>
                                            Código de Ativação
                                            <div class="descricao">Foi enviado para o seu email de cadastro.</div>
                                        </label>
                                        <input type="hidden" name="username" id="inputCodeUsername" maxlength="20" required>
                                        <input type="text" name="Code" id="inputCode" maxlength="20" required>
                                        <div id="mensagem-code" class="alerta"></div>
                                    </div>
                                    <div class="bloco-form" style="padding-bottom: 0; border-bottom: 0;">
                                        <button class="bt-enviar" id="bt-ativar">Ativar Conta</button>
                                    </div>
                                </div>
                            </div>
                        </article>

                    </div>
                </div>            
            </div>            
        </div>
    </div>
</div>
<script>
    var gData;
    docReady(function() {
        cj('#inputUsername, #inputUsernameReg, #inputUsername-login').on('keyup', function() {
            var raw_text =  cj(this).val();
            var return_text = raw_text.replace(/[^a-zA-Z0-9_]/g,'');
            cj('#mensagem-username, #mensagem-username-reg, #mensagem-username-log').hide();
            cj(this).val(return_text);
        });
        
        var reg = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;
        
        cj('#bt-recover').on('click', function(){
            cj('#mensagem-password-log, #mensagem-username-log, #mensagem-usernameemail-recover').hide();
            cj('#inputUsernameEmail-recover').val();
            var params = {
                user: cj('#inputUsernameEmail-recover').val(),
            };
            if(params.user.trim().length == 0){
                cj('#mensagem-usernameemail-recover').show();
                cj('#mensagem-usernameemail-recover').html('Necessário preencher o campo.');
            }else{
                cj('.loading-in-form-block').css({display: 'flex'})
                const info = fetch(site_url() + 'crystal/login/recuperar/', {
                    method:'POST',
                    body: JSON.stringify( params ) 
                })
                .then((response) => {
                    cj('.loading-in-form-block').css({display: 'none'})
                    return response.json()
                })
                .then((info) => {
                    return info;
                });
                
                const build = async () => {
                    const _json = await info;
                    cj('#mensagem-recovery').show();
                };
                
                build();
            }
        });
        
        cj('#bt-redefine').on('click', function(){
            cj('#mensagem-password-log, #mensagem-username-log').hide();
            var params = {
                code: '<?php !empty($code) ? $code : 0?>',
                password: cj('#inputPassword-redefine').val()
            };
            if(params.password.length < 8){
                cj('#mensagem-password-redefine').show();
                cj('#mensagem-password-redefine').html('Necessário pelo menos 8 caracteres.');
            }else if(params.password.search(/\d/) == -1){
                cj('#mensagem-password-redefine').show();
                cj('#mensagem-password-redefine').html('Sua senha precisa de pelo menos 1 número.');
            }else if(params.password.search(/[a-zA-Z]/) == -1){
                cj('#mensagem-password-redefine').show();
                cj('#mensagem-password-redefine').html('Sua senha precisa de pelo menos uma letra.');
            }else{
                if(params.code.length == 0){
                    cj('#mensagem-usernameemail-recover').show();
                    cj('#mensagem-usernameemail-recover').html('Código não identificado.');
                }else{
                    cj('.loading-in-form-block').css({display: 'flex'})
                    const info = fetch(site_url() + 'crystal/login/redefinir/', {
                        method:'POST',
                        body: JSON.stringify( params ) 
                    })
                    .then((response) => { 
                        cj('.loading-in-form-block').css({display: 'none'})
                        return response.json()
                    })
                    .then((info) => {
                        return info;
                    });
                    
                    const build = async () => {
                        const _json = await info;
                        var html  = ''; 
                        if(_json.status == true){
                            window.location.href = site_url() + 'login/';
                        }else if(_json.status == 'insertedNoActivation'){
                            cj('#inputCodeUsername').val(params.username.trim());
                            cj('#username-screen, #username-screen, #login-screen, #register-screen').hide();
                            cj('#activation-screen').show();
                        }else if(_json.status == 'invalidLoginInfo'){
                            cj('#mensagem-password-log').show();
                            cj('#mensagem-password-log').html('Informações de login inválidas.');
                        }
                    };
                    
                    build();
                }         
            }
        });

        cj('#bt-ativar').on('click', function(){
            var params = {
                code: cj('#inputCode').val(),
                username: cj('#inputCodeUsername').val()
            };
            if(params.code.trim().length == 0){
                cj('#mensagem-code').show();
                cj('#mensagem-code').html('Digite seu código de ativação.');
            }else{
                cj('.loading-in-form-block').css({display: 'flex'})
                const info = fetch(site_url() + 'crystal/ativar/', {
                    method:'POST',
                    body: JSON.stringify( params ) 
                })
                .then((response) => {
                    cj('.loading-in-form-block').css({display: 'none'})
                    return response.json()
                })
                .then((info) => {
                    return info;
                });
                
                const build = async () => {
                    const _json = await info;
                    var html  = ''; 
                    if(_json.status == true){
                        <?php if(!empty($estado) && $estado == 'ativo'){?>
                        window.location.href = site_url();
                        <?php }else{ ?>
                        window.location.href = site_url() + 'login/ativo/';
                        <?php } ?>
                    }else if(_json.status == 'invalidCode'){
                        cj('#mensagem-code').show();
                        cj('#mensagem-code').html('Código inválido.');
                    }
                };
                
                build();                
            }
        });

        cj('#bt-registrar').on('click', function(){
            cj('#mensagem-password-reg, #mensagem-email-reg, #mensagem-username-reg').hide();
            var error = false;
            var params = {
                username: cj('#inputUsernameReg').val(),
                email: cj('#inputEmailReg').val(),
                password: cj('#inputPasswordReg').val()
            }

            console.log('params', params, reg.test(String(params.email).toLowerCase()))

            if(params.username.trim().length == 0){
                cj('#mensagem-username-reg').show();
                cj('#mensagem-username-reg').html('Nome de usuário é obrigatório.');
                error = true;
            }else if(params.username.length < 3){
                cj('#mensagem-username-reg').show();
                cj('#mensagem-username-reg').html('Nome muito curto. Mínimo 3 caracteres, máximo 20.');
                error = true;
            }else if(params.username.length > 20){
                cj('#mensagem-username-reg').show();
                cj('#mensagem-username-reg').html('Nome muito longo. Mínimo 3 caracteres, máximo 20.');
                error = true;
            }

            if(params.email.trim().length == 0){
                cj('#mensagem-email-reg').show();
                cj('#mensagem-email-reg').html('Endereço de E-Mail é obrigatório.');
                error = true;
            }else if(!reg.test(String(params.email).toLowerCase())){
                cj('#mensagem-email-reg').show();
                cj('#mensagem-email-reg').html('Utilize um endereço de email válido.');
                error = true;
            }
            
            if(params.password.length < 8){
                cj('#mensagem-password-reg').show();
                cj('#mensagem-password-reg').html('Senha muito curta. Mínimo 8 caracteres.');
                error = true;
            }else if(params.password.search(/\d/) == -1){
                cj('#mensagem-password-reg').show();
                cj('#mensagem-password-reg').html('Sua senha precisa de pelo menos 1 número.');
                error = true;
            }else if(params.password.search(/[a-zA-Z]/) == -1){
                cj('#mensagem-password-reg').show();
                cj('#mensagem-password-reg').html('Sua senha precisa de pelo menos uma letra.');
                error = true;
            }

            if(!error){
                cj('.loading-in-form-block').css({display: 'flex'})
                const info = fetch(site_url() + 'crystal/registro/', {
                    method:'POST',
                    body: JSON.stringify( params ) 
                })
                .then((response) => {
                    cj('.loading-in-form-block').css({display: 'none'})
                    return response.json()
                })
                .then((info) => {
                    return info;
                });
                
                const build = async () => {
                    const _json = await info;
                    var html  = ''; 
                    if(_json.status == true){
                        window.location.href = site_url();
                    }else if(_json.status == 'blankUsername'){
                        cj('#mensagem-username-reg').show();
                        cj('#mensagem-username-reg').html('Nome de usuário é obrigatório.');
                    }else if(_json.status == 'usernameTooShort'){
                        cj('#mensagem-username-reg').show();
                        cj('#mensagem-username-reg').html('Nome muito curto. Mínimo 3 caracteres, máximo 20.');
                    }else if(_json.status == 'usernameTooLong'){
                        cj('#mensagem-username-reg').show();
                        cj('#mensagem-username-reg').html('Nome muito longo. Mínimo 3 caracteres, máximo 20.');
                    }else if(_json.status == 'badUsername'){
                        cj('#mensagem-username-reg').show();
                        cj('#mensagem-username-reg').html('Nome de usuário é inválido...');
                    }else if(_json.status == 'usernameInUse'){
                        cj('#mensagem-username-reg').show();
                        cj('#mensagem-username-reg').html('Nome escolhido já está em uso.');
                    }else if(_json.status == 'emailInUse'){
                        cj('#mensagem-email-reg').show();
                        cj('#mensagem-email-reg').html('Endereço de e-mail já está em uso.');
                    }else if(_json.status == 'insertedNoActivation'){
                        cj('#inputCodeUsername').val(params.username.trim());
                        cj('#username-screen, #username-screen, #login-screen, #register-screen').hide();
                        cj('#activation-screen').show();
                    }
                };
                
                build();
            }

        });

        cj('#bt-finalizar').on('click', function(){
            cj('.loading-in-form-block').css({display: 'flex'})
            gData.username = cj('#inputUsername').val();
            const info = fetch(site_url() + 'crystal/login/google/username/', {
                method:'POST',
                body: JSON.stringify( gData ) 
            })
            .then((response) => {
                cj('.loading-in-form-block').css({display: 'none'})
                return response.json()
            })
            .then((info) => {
                return info;
            });
            
            const build = async () => {
                const _json = await info;
                var html  = ''; 
                    if(_json.status == true){
                        window.location.href = site_url();
                    }else if(_json.status == 'noUsername'){
                        cj('#login-screen, #register-screen').hide();
                        cj('#username-screen').show();
                    }else if(_json.status == 'usernameTooShort'){
                        cj('#username-screen').show();
                        cj('#mensagem-username').show();
                        cj('#mensagem-username').html('Nome muito curto. Mínimo 3 caracteres, máximo 20.');
                    }else if(_json.status == 'usernameTooLong'){
                        cj('#username-screen').show();
                        cj('#mensagem-username').show();
                        cj('#mensagem-username').html('Nome muito longo. Mínimo 3 caracteres, máximo 20.');
                    }else if(_json.status == 'badUsername'){
                        cj('#username-screen').show();
                        cj('#mensagem-username').show();
                        cj('#mensagem-username').html('Nome de usuário é inválido...');
                    }else if(_json.status == 'usernameInUse'){
                        cj('#username-screen').show();
                        cj('#mensagem-username').show();
                        cj('#mensagem-username').html('Nome escolhido já está em uso.');
                    }
            };
            
            build();
        });
    });
    particlesJS("particles-js", {
        "particles": {
            "number": {
                "value": 100,
                "density": {
                    "enable": true,
                    "value_area": 700
                }
            },
            "color": {
                "value": "#fff8e5"
            },
            "shape": {
                "type": "circle",
                "stroke": {
                    "width": 0,
                    "color": "#000000"
                },
                "polygon": {
                    "nb_sides": 5
                },
                "image": {
                    "src": "img/github.svg",
                    "width": 100,
                    "height": 100
                }
            },
            "opacity": {
                "value": 0.5,
                "random": false,
                "anim": {
                    "enable": false,
                    "speed": 1,
                    "opacity_min": 0.1,
                    "sync": false
                }
            },
            "size": {
                "value": 3,
                "random": true,
                "anim": {
                    "enable": false,
                    "speed": 40,
                    "size_min": 0.1,
                    "sync": false
                }
            },
            "line_linked": {
                "enable": true,
                "distance": 140,
                "color": "#fff8e5",
                "opacity": 0.4,
                "width": 1
            },
            "move": {
                "enable": true,
                "speed": 4,
                "direction": "none",
                "random": false,
                "straight": false,
                "out_mode": "bounce",
                "bounce": false,
                "attract": {
                    "enable": true,
                    "rotateX": 600,
                    "rotateY": 1200
                }
            }
        },
        "interactivity": {
            "detect_on": "canvas",
            "events": {
                "onhover": {
                    "enable": false,
                    "mode": "repulse"
                },
                "onclick": {
                    "enable": false,
                    "mode": "push"
                },
                "resize": false
            },
            "modes": {
                "grab": {
                    "distance": 400,
                    "line_linked": {
                        "opacity": 1
                    }
                },
                "bubble": {
                    "distance": 400,
                    "size": 40,
                    "duration": 2,
                    "opacity": 8,
                    "speed": 3
                },
                "repulse": {
                    "distance": 200,
                    "duration": 0.4
                },
                "push": {
                    "particles_nb": 4
                },
                "remove": {
                    "particles_nb": 2
                }
            }
        },
        "retina_detect": true
    });

</script>