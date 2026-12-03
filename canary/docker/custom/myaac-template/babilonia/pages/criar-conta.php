<?php
/**
 * BabiloniaOT — Criar Conta (estilo Rubinot) — página do template babilonia.
 * Rota: index.php/criar-conta
 * Login por e-mail (Canary autentica por email no protocolo 15.25).
 * Reusa as funções nativas do MyAAC (OTS_Account, encrypt) — hash idêntico ao nativo.
 * Campos extras: cpf, birthdate (colunas novas em accounts), nome completo em rlname.
 * OBS: 2FA/e-mail de verificação é Fase 2 (ainda não implementado aqui).
 */

defined('MYAAC') or die('Direct access not allowed!');

$title = 'Criar Conta';

// valida CPF (formato + dígito verificador; NÃO valida titularidade na Receita)
function babilonia_valid_cpf($cpf) {
    $cpf = preg_replace('/[^0-9]/', '', (string)$cpf);
    if (strlen($cpf) != 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
        return false;
    }
    for ($t = 9; $t < 11; $t++) {
        $d = 0;
        for ($c = 0; $c < $t; $c++) {
            $d += (int)$cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ((int)$cpf[$c] !== $d) {
            return false;
        }
    }
    return true;
}

function babilonia_age_from($birthdate) {
    $d = DateTime::createFromFormat('Y-m-d', $birthdate);
    if (!$d) return -1;
    $now = new DateTime('today');
    return (int)$d->diff($now)->y;
}

$errors = [];
$success = false;
$old = ['email' => '', 'cpf' => '', 'fullname' => '', 'birthdate' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfProtect();

    $email         = trim((string)($_POST['email'] ?? ''));
    $cpf           = trim((string)($_POST['cpf'] ?? ''));
    $fullname      = trim((string)($_POST['fullname'] ?? ''));
    $birthdate     = trim((string)($_POST['birthdate'] ?? ''));
    $password      = (string)($_POST['password'] ?? '');
    $password_conf = (string)($_POST['password_confirm'] ?? '');
    $accept_rules  = isset($_POST['accept_rules']);
    $confirm_age   = isset($_POST['confirm_age']);

    $old = ['email' => $email, 'cpf' => $cpf, 'fullname' => $fullname, 'birthdate' => $birthdate];

    // e-mail
    if (!Validator::email($email)) {
        $errors['email'] = 'E-mail inválido.';
    } else {
        $exists = new OTS_Account();
        $exists->findByEMail($email);
        if ($exists->isLoaded()) {
            $errors['email'] = 'Já existe uma conta com este e-mail.';
        }
    }
    // CPF
    if (!babilonia_valid_cpf($cpf)) {
        $errors['cpf'] = 'CPF inválido.';
    }
    // nome completo
    if (mb_strlen($fullname) < 5 || !str_contains($fullname, ' ')) {
        $errors['fullname'] = 'Informe seu nome completo.';
    }
    // nascimento / idade
    $age = babilonia_age_from($birthdate);
    if ($age < 0) {
        $errors['birthdate'] = 'Data de nascimento inválida.';
    } elseif ($age < 18) {
        $errors['birthdate'] = 'Você precisa ter 18 anos ou mais.';
    }
    // senha
    if (strlen($password) < 8) {
        $errors['password'] = 'A senha deve ter no mínimo 8 caracteres.';
    } elseif ($password !== $password_conf) {
        $errors['password'] = 'As senhas não conferem.';
    }
    // checkboxes
    if (!$confirm_age) {
        $errors['confirm_age'] = 'Você precisa confirmar que tem 18 anos ou mais.';
    }
    if (!$accept_rules) {
        $errors['accept_rules'] = 'Você precisa aceitar as Regras, Termos e Política de Privacidade.';
    }

    if (empty($errors)) {
        $newAccount = new OTS_Account();
        $newAccount->createWithEmail($email);  // name = uniqid interno; login é por e-mail

        $pwd = $password;
        if (USE_ACCOUNT_SALT) {
            $salt = generateRandomString(10, false, true, true);
            $pwd = $salt . $pwd;
        }
        $newAccount->setPassword(encrypt($pwd));
        $newAccount->setEMail($email);

        $premDays = setting('core.account_premium_days');
        if ($premDays && $premDays > 0) {
            $newAccount->setPremDays($premDays);
        }
        $newAccount->save();

        if (USE_ACCOUNT_SALT) {
            $newAccount->setCustomField('salt', $salt);
        }
        $newAccount->setCustomField('created', time());
        // campos BabiloniaOT
        $newAccount->setCustomField('rlname', $fullname);
        $newAccount->setCustomField('cpf', preg_replace('/[^0-9]/', '', $cpf));
        $newAccount->setCustomField('birthdate', $birthdate);
        $newAccount->logAction('Conta criada pelo site (BabiloniaOT).');

        $success = true;
        $old = ['email' => '', 'cpf' => '', 'fullname' => '', 'birthdate' => ''];
    }
}

function bc_err($errors, $k) { return isset($errors[$k]) ? '<div class="bc-f-err">' . htmlspecialchars($errors[$k]) . '</div>' : ''; }
?>
<style>
.bc-reg{max-width:820px;margin:0 auto;}
.bc-reg .CaptionContainer{} /* usa o header azul do tema */
.bc-reg-body{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:20px;}
.bc-grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
@media(max-width:620px){.bc-grid2{grid-template-columns:1fr;}}
.bc-field label{display:block;color:#5a3f12;font-weight:bold;margin:0 0 5px;font-size:14px;}
.bc-field input{width:100%;padding:10px 12px;border:1px solid #9c7b3a;border-radius:6px;background:#fffdf6;color:#3a2c12;font-size:14px;box-sizing:border-box;outline:none;}
.bc-field input:focus{border-color:#caa23f;box-shadow:0 0 0 2px rgba(202,162,63,.3);}
.bc-field .hint{color:#6a5633;font-size:12px;margin-top:4px;}
.bc-f-err{color:#b23;font-size:12px;font-weight:bold;margin-top:4px;}
.bc-checks{margin:16px 0;color:#3a2c12;}
.bc-checks label{display:flex;align-items:flex-start;gap:8px;margin:8px 0;cursor:pointer;}
.bc-checks a{color:#2c6aa0;font-weight:bold;}
.bc-submit{text-align:center;margin-top:8px;}
.bc-submit button{background:linear-gradient(#5a92c8,#3d6fa6);border:1px solid #2c537d;color:#fff;font-weight:bold;
  padding:11px 28px;border-radius:7px;cursor:pointer;font-size:15px;}
.bc-submit button:hover{filter:brightness(1.08);}
.bc-ok{background:#1f5c2e;color:#eafff0;border:1px solid #2e8043;border-radius:7px;padding:16px;margin:0 0 16px;line-height:1.5;}
</style>

<div class="maac-content bc-reg">
  <div class="CaptionContainer"><div class="Text">Criar Conta</div></div>
  <div class="bc-reg-body">

    <?php if ($success): ?>
      <div class="bc-ok">
        <b>Conta criada com sucesso!</b><br>
        Faça login no jogo e no site usando o seu <b>e-mail</b> e a senha que você cadastrou.
      </div>
      <div style="text-align:center"><a href="<?php echo BASE_URL; ?>index.php/account/manage">Ir para o login</a></div>
    <?php else: ?>

      <form method="post" action="<?php echo BASE_URL; ?>index.php/criar-conta" autocomplete="off">
        <?php echo csrf(); ?>
        <div class="bc-grid2">
          <div class="bc-field">
            <label>E-mail</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($old['email']); ?>" placeholder="seu@email.com" maxlength="255"/>
            <?php echo bc_err($errors,'email'); ?>
          </div>
          <div class="bc-field">
            <label>CPF</label>
            <input type="text" name="cpf" value="<?php echo htmlspecialchars($old['cpf']); ?>" placeholder="000.000.000-00" maxlength="14"/>
            <div class="hint">Nome completo e data de nascimento devem bater com o CPF.</div>
            <?php echo bc_err($errors,'cpf'); ?>
          </div>
          <div class="bc-field">
            <label>Nome Completo</label>
            <input type="text" name="fullname" value="<?php echo htmlspecialchars($old['fullname']); ?>" placeholder="Digite seu nome completo" maxlength="120"/>
            <?php echo bc_err($errors,'fullname'); ?>
          </div>
          <div class="bc-field">
            <label>Data de Nascimento</label>
            <input type="date" name="birthdate" value="<?php echo htmlspecialchars($old['birthdate']); ?>"/>
            <?php echo bc_err($errors,'birthdate'); ?>
          </div>
          <div class="bc-field">
            <label>Senha</label>
            <input type="password" name="password" placeholder="Mínimo de 8 caracteres" maxlength="60"/>
            <?php echo bc_err($errors,'password'); ?>
          </div>
          <div class="bc-field">
            <label>Confirmar Senha</label>
            <input type="password" name="password_confirm" placeholder="Repita sua senha" maxlength="60"/>
          </div>
        </div>

        <div class="bc-checks">
          <label><input type="checkbox" name="confirm_age" value="1"> Confirmo que tenho 18 anos ou mais.</label>
          <?php echo bc_err($errors,'confirm_age'); ?>
          <label><input type="checkbox" name="accept_rules" value="1"> Li e aceito as
            <a href="<?php echo BASE_URL; ?>index.php/regras" target="_blank" rel="noopener">Regras do Jogo</a>,
            <a href="<?php echo BASE_URL; ?>index.php/documentos-legais#termos" target="_blank" rel="noopener">Termos de Serviço</a> e
            <a href="<?php echo BASE_URL; ?>index.php/documentos-legais#privacidade" target="_blank" rel="noopener">Política de Privacidade</a>.</label>
          <?php echo bc_err($errors,'accept_rules'); ?>
        </div>

        <div class="bc-submit">
          <button type="submit">Criar conta</button>
        </div>
      </form>

    <?php endif; ?>
  </div>
</div>
