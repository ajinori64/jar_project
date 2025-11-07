FROM node:22-alpine as node
FROM nginx:1.29-alpine

# alpineはashがデフォルトのシェル
SHELL [ "/bin/ash", "-ouex", "pipefail", "-c" ]

# タイムゾーン
ENV TZ=Asia/Tokyo

# 仮想パッケージ(--virtual=name)を使用する
# これを一括で削除してイメージのサイズを小さくする
RUN apk update && \
    apk add --update --no-cache --virtual=.build-dependencies g++

# node
COPY --from=node /usr/local/bin /usr/local/bin
# npm
COPY --from=node /usr/local/lib /usr/local/lib
# yarn
COPY --from=node /opt /opt

# Nginxの設定ファイル
COPY ./infra/docker/nginx/*.conf /etc/nginx/conf.d/

# 作業ディレクトリ
WORKDIR /work/backend