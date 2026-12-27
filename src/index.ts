import { Container, getContainer } from "@cloudflare/containers";

interface Env {
  GYM_CONTAINER: DurableObjectNamespace<GymContainer>;
  DB_DRIVER: string;
  DB_PORT: string;
  DB_NAME: string;
  DB_HOST: string;
  DB_USER: string;
  DB_PASS: string; // secret
}

// The PHP + Apache container. It sleeps after 10 minutes without visitors
// (no cost while asleep) and wakes up on the next request.
export class GymContainer extends Container<Env> {
  defaultPort = 80;
  sleepAfter = "10m";

  constructor(ctx: DurableObjectState<{}>, env: Env) {
    super(ctx, env);
    // Hand the database settings to PHP (read with getenv() in functions/functions.php)
    this.envVars = {
      DB_DRIVER: env.DB_DRIVER,
      DB_HOST: env.DB_HOST,
      DB_PORT: env.DB_PORT,
      DB_NAME: env.DB_NAME,
      DB_USER: env.DB_USER,
      DB_PASS: env.DB_PASS,
    };
  }
}

export default {
  async fetch(request: Request, env: Env): Promise<Response> {
    // Always the same single instance, so PHP login sessions stay in one place
    return getContainer(env.GYM_CONTAINER).fetch(request);
  },
};
