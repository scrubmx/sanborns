#!/usr/bin/env bash

# Stop script on error signal
set -e

# Bail if the deploy token is not defined
[ -z "${FORGE_DEPLOY_TOKEN}" ] && { echo -e "\nFORGE_DEPLOY_TOKEN is not defined"; exit 1; }

# Trigger the deploy with a request to the webhook
curl --header "Content-Type: application/x-www-form-urlencoded" \
     --data-urlencode "token=$FORGE_DEPLOY_TOKEN" \
     --request POST "https://forge.laravel.com/servers/$FORGE_SERVER_ID/sites/$FORGE_SITE_ID/deploy/http"

echo -e "\nDetails: https://forge.laravel.com/servers/$FORGE_SERVER_ID/sites/$FORGE_SITE_ID\n"
echo -e "\e[0;32mSuccessfully triggered the forge deploy script\e[0m"

exit 0
