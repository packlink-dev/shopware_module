{block name="get_registration_links"}
    {if isset($response)}
        {$response|@json_encode}
    {/if}
{/block}