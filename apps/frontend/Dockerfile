FROM node:24-alpine AS build

WORKDIR /app

COPY package*.json .npmrc ./
RUN npm ci

COPY . .
RUN npm run build

FROM nginx:1-alpine

COPY --from=build /app/dist /usr/share/nginx/html
