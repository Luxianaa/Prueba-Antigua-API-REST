const {
  GraphQLObjectType,
  GraphQLString,
  GraphQLSchema,
  GraphQLList,
  GraphQLID,
  GraphQLNonNull,
} = require("graphql");

const { Persona, Profesion } = require("./database");
const { argsToArgsConfig } = require("graphql/type/definition");

const ProfesionType = new GraphQLObjectType({
  name: "Profesion",
  fields: {
    id: { type: GraphQLString },
    nombre: { type: GraphQLString },
  },
});

const PersonaType = new GraphQLObjectType({
  name: "Persona",
  fields: {
    id: { type: GraphQLString },
    CI: { type: GraphQLString },
    Nombres: { type: GraphQLString },
    PrimerApellido: { type: GraphQLString },
    SegundoApellido: { type: GraphQLString },
    profesion: {
      type: ProfesionType,
      resolve(parent) {
        return parent.getProfesion ? parent.getProfesion() : null;
      },
    },
  },
});

const RootQuery = new GraphQLObjectType({
  name: "RootQueryType",
  fields: {
    personas: {
      type: new GraphQLList(PersonaType),
      resolve() {
        return Persona.findAll();
      },
    },
    personaPorCI: {
      type: PersonaType,
      args: { CI: { type: GraphQLString } },
      resolve(parent, args) {
        return Persona.findOne({ where: { CI: args.CI } });
      },
    },
  },
});
//Mjtation
const Mutation = new GraphQLObjectType({
  name: "Mutation",
  fields: {
    addPersona: {
      type: PersonaType,
      args: {
        // id: { type: new GraphQLNonNull(GraphQLString) },
        CI: { type: new GraphQLNonNull(GraphQLString) },
        Nombres: { type: new GraphQLNonNull(GraphQLString) },
        PrimerApellido: { type: new GraphQLNonNull(GraphQLString) },
        SegundoApellido: { type: new GraphQLNonNull(GraphQLString) },
      },
      resolve(parent, args) {
        return Persona.create({
          CI: args.CI,
          Nombres: args.Nombres,
          PrimerApellido: args.PrimerApellido,
          SegundoApellido: args.SegundoApellido,
        });
      },
    },
    updatePersona: {
      type: PersonaType,
      args: {
        id: { type: new GraphQLNonNull(GraphQLString) },
        CI: { type: GraphQLString },
        Nombres: { type: GraphQLString },
        PrimerApellido: { type: GraphQLString },
        SegundoApellido: { type: GraphQLString },
      },
      resolve(parent, args) {
        return Persona.findByPk(args.id).then((persona) => {
          if (!persona) {
            throw new Error("Persona no encontrada");
          }
          return persona.update({
            CI: args.CI !== undefined ? args.CI : persona.CI,
            Nombres:
              args.Nombres !== undefined ? args.Nombres : persona.Nombres,
            PrimerApellido:
              args.PrimerApellido !== undefined
                ? args.PrimerApellido
                : persona.PrimerApellido,
            SegundoApellido:
              args.SegundoApellido !== undefined
                ? args.SegundoApellido
                : persona.SegundoApellido,
          });
        });
      },
    },
  },
});

module.exports = new GraphQLSchema({
  query: RootQuery,
  mutation: Mutation,
});
