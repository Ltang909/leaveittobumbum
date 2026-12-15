import registry from "../../hostinger/public_html/tools/registry.json";

export type Tool = {
  key: string;
  name: string;
  cardTitle?: string[];
  tag: string;
  icon: string;
  iconImg?: string;
  description: string;
  url: string;
  cta: string;
  mascot?: string;
  popular?: boolean;
};

const data = registry as { tools: Tool[] };

export const tools: Tool[] = data.tools;
