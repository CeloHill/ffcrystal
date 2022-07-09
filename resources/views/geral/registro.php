<div class="plog">
    <div class="background-login" style="background-image:url(http://localhost/gamerscafe/view/images/login-background-teste-10.jpg)">
        <div class="particulas" id="particles-js">

        <canvas class="particles-js-canvas-el" width="1903" height="850" style="width: 100%; height: 100%;"></canvas></div>        
    </div>
    <div class="col-12">
        <div class="container">
            <div class="row justify-content-center linha-form">
                <div class="col-xl-4 col-lg-6 col-md-10 col-sm-12 align-self-center">
                    <div class="bloco-login">
                        <article class="bloco-registro-login-cl registro">
                            <div class="bloco-interno">
                                <div class="loading-in-form-block">
                                    <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
                                </div>
                                <header>
                                    <h3>Cadastro</h3>
                                </header>
                                <form action="javascript:validaLogin()" method="POST" id="form-login">
                                    <div class="mensagem" id="mensagem-login" style="display:none"></div>
                                    <div class="form">
                                        <div class="bloco-form">
                                            <label>
                                                Usuário
                                                <div class="descricao">Utilize apenas letras e números.</div>
                                            </label>
                                            <input type="text" name="usuario" maxlength="20" required="">
                                        </div>
                                        <div class="bloco-form">
                                            <label>
                                                E-Mail
                                                <div class="descricao">Necessário para ativar sua conta.</div>
                                            </label>
                                            <input type="text" name="email" required="" kl_ab.original_type="email">
                                        </div>
                                        <div class="bloco-form">
                                            <label>
                                                Senha
                                                <div class="descricao">A Senha deve conter no mínimo 8 digítos. Deve ter pelo menos um número e uma letra.</div>
                                            </label>
                                            <input type="password" name="senha">
                                        </div>
                                        <div class="bloco-form" style="padding-bottom: 0; border-bottom: 0;">
                                            <button class="bt-enviar" id="bt-login">Registrar</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="login-externo g-signin2"  data-onsuccess="onSignIn">
                                <a class="login-externo-google" href="{GOOGLE_ACCOUNT_LINK}">Registrar com conta da Google</a>
                            </div>
                        </article>
                    </div>
                </div>            
            </div>            
        </div>
    </div>
</div>

<script>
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