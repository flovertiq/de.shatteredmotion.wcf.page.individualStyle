<dl>
    <dt><label for="styleID">{lang}wcf.acp.page.styleID{/lang}</label></dt>
    <dd>
        <select id="styleID" name="styleID">
            <option value="0">{lang}wcf.global.noSelection{/lang}</option>
            {htmlOptions options=$availableStyles selected=$styleID}
        </select>
        <small>{lang}wcf.acp.page.styleID.description{/lang}</small>
    </dd>
</dl>
