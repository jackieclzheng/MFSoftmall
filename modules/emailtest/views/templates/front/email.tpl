{* {extends file='page.tpl'} *}

{block name='page_content'}
    <div class="emailtest-form">
        <h2>{$smarty.const.EMAILTEST_TITLE|default:'发送电子邮件'}</h2>
        
        {if isset($confirmation)}
            <div class="alert alert-success">{$confirmation}</div>
        {/if}
        
        {if isset($error)}
            <div class="alert alert-danger">{$error}</div>
        {/if}
        
        <form action="{$link->getModuleLink('emailtest', 'email')}" method="post">
            <div class="form-group">
                <label for="email">电子邮件:</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="subject">主题:</label>
                <input type="text" name="subject" id="subject" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="message">消息:</label>
                <textarea name="message" id="message" class="form-control" required></textarea>
            </div>
            <button type="submit" name="submitEmailTest" class="btn btn-primary">发送</button>
        </form>
    </div>
{/block}
