const { Sequelize, DataTypes } = require("sequelize");

const sequelize = new Sequelize("segip_db", "root", "", {
  host: "localhost",
  dialect: "mysql",
  logging: false,
});

const Persona = sequelize.define(
  "Persona",
  {
    id: {
      type: DataTypes.BIGINT.UNSIGNED,
      autoIncrement: true,
      primaryKey: true,
    },
    CI: {
      type: DataTypes.STRING(20),
      allowNull: false,
    },
    Nombres: {
      type: DataTypes.STRING(100),
      allowNull: false,
    },
    PrimerApellido: {
      type: DataTypes.STRING(100),
      allowNull: false,
    },
    SegundoApellido: {
      type: DataTypes.STRING(100),
      allowNull: true,
    },
  },
  {
    tableName: "personas",
    timestamps: false,
    // createdAt: "created_at",
    // updatedAt: "updated_at",
  }
);

const Profesion = sequelize.define(
  "Profesion",
  {
    id: {
      type: DataTypes.BIGINT.UNSIGNED,
      autoIncrement: true,
      primaryKey: true,
    },
    nombre: {
      type: DataTypes.STRING(100),
      allowNull: false,
    },
  },
  {
    tableName: "profesiones",
    timestamps: true,
    createdAt: "created_at",
    updatedAt: "updated_at",
  }
);
Persona.belongsTo(Profesion, { foreignKey: "profesionId", as: "profesiones" });
Profesion.hasMany(Persona, { foreignKey: "profesionId", as: "personas" });

module.exports = { sequelize, Persona, Profesion };
