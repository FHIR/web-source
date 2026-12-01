# Resource US Behavioral Health Profiles Implementation Guide



## Resource Content

```json
{
  "resourceType" : "ImplementationGuide",
  "id" : "fhir.onc.bhp",
  "language" : "en",
  "extension" : [{
    "url" : "http://hl7.org/fhir/5.0/StructureDefinition/extension-ImplementationGuide.identifier",
    "valueIdentifier" : {
      "system" : "urn:ietf:rfc:3986",
      "value" : "urn:oid:2.16.840.1.113883.4.642.40.1001"
    }
  }],
  "url" : "http://fhir.org/guides/onc/bhp/ImplementationGuide/fhir.onc.bhp",
  "version" : "0.2.0",
  "name" : "FhirGuidesOncBhp",
  "title" : "US Behavioral Health Profiles Implementation Guide",
  "status" : "active",
  "date" : "2026-12-01T21:34:22+11:00",
  "publisher" : "ONC",
  "contact" : [{
    "name" : "ONC",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.healthit.gov/"
    },
    {
      "system" : "email",
      "value" : "info@healthit.gov"
    }]
  }],
  "description" : "US Behavioral Health Profiles Implementation Guide",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "US",
      "display" : "United States of America"
    }]
  }],
  "packageId" : "fhir.onc.bhp",
  "license" : "CC0-1.0",
  "fhirVersion" : ["4.0.1"],
  "dependsOn" : [{
    "id" : "hl7tx",
    "extension" : [{
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/implementationguide-dependency-comment",
      "valueMarkdown" : "Automatically added as a dependency - all IGs depend on HL7 Terminology"
    }],
    "uri" : "http://terminology.hl7.org/ImplementationGuide/hl7.terminology",
    "packageId" : "hl7.terminology.r4",
    "version" : "7.5.0"
  },
  {
    "id" : "hl7ext",
    "extension" : [{
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/implementationguide-dependency-comment",
      "valueMarkdown" : "Automatically added as a dependency - all IGs depend on the HL7 Extension Pack"
    }],
    "uri" : "http://hl7.org/fhir/extensions/ImplementationGuide/hl7.fhir.uv.extensions",
    "packageId" : "hl7.fhir.uv.extensions.r4",
    "version" : "5.4.1"
  },
  {
    "id" : "hl7_fhir_us_core",
    "uri" : "http://hl7.org/fhir/us/core/ImplementationGuide/hl7.fhir.us.core",
    "packageId" : "hl7.fhir.us.core",
    "version" : "6.1.0"
  },
  {
    "id" : "hl7_fhir_us_sdoh_clinicalcare",
    "uri" : "http://hl7.org/fhir/us/sdoh-clinicalcare/ImplementationGuide/hl7.fhir.us.sdoh-clinicalcare",
    "packageId" : "hl7.fhir.us.sdoh-clinicalcare",
    "version" : "2.3.0"
  },
  {
    "id" : "hl7_fhir_us_military_service",
    "uri" : "http://hl7.org/fhir/us/military-service/ImplementationGuide/hl7.fhir.us.military-service",
    "packageId" : "hl7.fhir.us.military-service",
    "version" : "1.0.0"
  }],
  "definition" : {
    "extension" : [{
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/expansion-parameters",
      "valueReference" : {
        "reference" : "Parameters/expansion-parameters"
      }
    },
    {
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-internal-dependency",
      "valueCode" : "hl7.fhir.uv.tools.r4#1.3.1"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "copyrightyear"
      },
      {
        "url" : "value",
        "valueString" : "2026+"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "releaselabel"
      },
      {
        "url" : "value",
        "valueString" : "trial-use"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "auto-oid-root"
      },
      {
        "url" : "value",
        "valueString" : "2.16.840.1.113883.4.642.40.1001"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "pin-canonicals"
      },
      {
        "url" : "value",
        "valueString" : "pin-all"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-expansion-params"
      },
      {
        "url" : "value",
        "valueString" : "../../input/_resources/exp-params.json"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "display-warnings"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "no-cibuild-issues"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "suppress-mappings"
      },
      {
        "url" : "value",
        "valueString" : "*"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "autoload-resources"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-liquid-template"
      },
      {
        "url" : "value",
        "valueString" : "template/liquid"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-liquid-template"
      },
      {
        "url" : "value",
        "valueString" : "input/liquid"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-image-source"
      },
      {
        "url" : "value",
        "valueString" : "input/images-source"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-image-source"
      },
      {
        "url" : "value",
        "valueString" : "template/images-source"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-qa"
      },
      {
        "url" : "value",
        "valueString" : "temp/qa"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-temp"
      },
      {
        "url" : "value",
        "valueString" : "temp/pages"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-output"
      },
      {
        "url" : "value",
        "valueString" : "output"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-suppressed-warnings"
      },
      {
        "url" : "value",
        "valueString" : "input/ignoreWarnings.txt"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "path-history"
      },
      {
        "url" : "value",
        "valueString" : "http://fhir.org/guides/onc/bhp/history.html"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "template-html"
      },
      {
        "url" : "value",
        "valueString" : "template-page.html"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "template-md"
      },
      {
        "url" : "value",
        "valueString" : "template-page-md.html"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-contact"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-context"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-copyright"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-jurisdiction"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-license"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-publisher"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-version"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "apply-wg"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "active-tables"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "fmm-definition"
      },
      {
        "url" : "value",
        "valueString" : "http://hl7.org/fhir/versions.html#maturity"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "propagate-status"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "excludelogbinaryformat"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "tabbed-snapshots"
      },
      {
        "url" : "value",
        "valueString" : "true"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    },
    {
      "extension" : [{
        "url" : "code",
        "valueCode" : "i18n-default-lang"
      },
      {
        "url" : "value",
        "valueString" : "en"
      }],
      "url" : "http://hl7.org/fhir/tools/StructureDefinition/ig-parameter"
    }],
    "resource" : [{
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "RelatedPerson"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-adult-child-relatedperson-example-1.html"
      }],
      "reference" : {
        "reference" : "RelatedPerson/adult-child-relatedperson-example-1"
      },
      "name" : "adult-child-relatedperson-example",
      "description" : "Example of patient related person",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-ace-example-1.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/ace-example-1"
      },
      "name" : "Adverse Childhood Experiences (ACEs) Assessment",
      "description" : "Example of a mental trauma or PTSD assessment/screening",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-alcohol-use-identification-test-1.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/alcohol-use-identification-test-1"
      },
      "name" : "Alcohol Use Disorder Identification Test - Consumption [AUDIT-C]",
      "description" : "Example of patient alcohol abuse health status assessment/screening",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-alcohol-prevetion-education-example-1.html"
      }],
      "reference" : {
        "reference" : "Procedure/alcohol-prevetion-education-example-1"
      },
      "name" : "alcohol-prevention-edu-example",
      "description" : "Example of patient alcohol cessation education",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-anxiety-assessment-observation-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/anxiety-assessment-observation-example-1"
      },
      "name" : "anxiety-assessment-obs-example",
      "description" : "Example of patient anxiety assessment/screening",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-ativan-discharge-med-example-1.html"
      }],
      "reference" : {
        "reference" : "MedicationRequest/ativan-discharge-med-example-1"
      },
      "name" : "ativan-discharge-example",
      "description" : "Example of discharge medication order of ativan",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-average-blood-pressure-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/average-blood-pressure-example-1"
      },
      "name" : "average-bp-example",
      "description" : "Example of patient average blood pressure",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-barthel-index-functional-status-example-1.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/barthel-index-functional-status-example-1"
      },
      "name" : "barthel-index-example",
      "description" : "Example of patient barthel index functional status (panel)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/bh-grant-info"
      },
      "name" : "Behavioral Health Grant Funding Information",
      "description" : "This profile defines the structure and terminology for Observations related to Program ID, number, and funding type. Feedback is requested throughout this profile, specifically do standard concepts exist for .category, .code, and .value[x]? Also, use of a complex extension to represent both grant number and program ID.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CodeSystem"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-codesystem-bh-funding-type-codes.html"
      }],
      "reference" : {
        "reference" : "CodeSystem/bh-funding-type-codes"
      },
      "name" : "Behavioral Health Program Funding Type Codes",
      "description" : "This CodeSystem defines coded concepts pertaining to a Behavioral Health program/grant.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-valueset-bh-funding-types.html"
      }],
      "reference" : {
        "reference" : "ValueSet/bh-funding-types"
      },
      "name" : "Behavioral Health Program Funding Types",
      "description" : "This ValueSet defines coded concepts pertaining to a Behavioral Health program/grant.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Medication"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-benzo-medication-example-1.html"
      }],
      "reference" : {
        "reference" : "Medication/benzo-medication-example-1"
      },
      "name" : "benzo-medication-example",
      "description" : "Example of patient benzo medication",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-benzo-order-example-1.html"
      }],
      "reference" : {
        "reference" : "MedicationRequest/benzo-order-example-1"
      },
      "name" : "benzo-order-example",
      "description" : "Example of patient benzo medication order from ED setting",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-bh-grant-info-observation-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/bh-grant-info-observation-example-1"
      },
      "name" : "bh-grant-info-obs-example",
      "description" : "Example of patient observation",
      "exampleCanonical" : "http://fhir.org/guides/onc/bhp/StructureDefinition/bh-grant-info|0.2.0"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-bh-prevention-education-program-example-1.html"
      }],
      "reference" : {
        "reference" : "Procedure/bh-prevention-education-program-example-1"
      },
      "name" : "bh-prevention-edu-example",
      "description" : "Example of education service provided to patient",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-blood-pressure-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/blood-pressure-example-1"
      },
      "name" : "blood-pressure-example",
      "description" : "Example of patient systolic and diastolic blood pressure measurements",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-bupropion-discharge-med-example-1.html"
      }],
      "reference" : {
        "reference" : "MedicationRequest/bupropion-discharge-med-example-1"
      },
      "name" : "bupropion-discharge-example",
      "description" : "Example of discharge medication order of bupropion",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationDispense"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-bupropion-dispense-example-1.html"
      }],
      "reference" : {
        "reference" : "MedicationDispense/bupropion-dispense-example-1"
      },
      "name" : "bupropion-dispense-example",
      "description" : "Example of patient bupropion dispensed from a community health center pharmacy",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "CareTeam"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-bh-care-team-example-1.html"
      }],
      "reference" : {
        "reference" : "CareTeam/bh-care-team-example-1"
      },
      "name" : "care-team-example",
      "description" : "Example of a mental health counselor as part of the care team",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-chest-pain-condition-example-1.html"
      }],
      "reference" : {
        "reference" : "Condition/chest-pain-condition-example-1"
      },
      "name" : "chest-pain-example",
      "description" : "Example of patient chest pain",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-C-SSRS-example-1.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/C-SSRS-example-1"
      },
      "name" : "Columbia-Suicide Severity Rating Scale (C-SSRS)",
      "description" : "Example of suicide risk assessment/screening",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-disability-status-observation-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/disability-status-observation-example-1"
      },
      "name" : "Comprehensive Universal Behavior Health Screen (CUBS)©",
      "description" : "Example of disability status health status assessment/screening",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Consent"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-SDOHCC-ConsentInformationDisclosure-example-1.html"
      }],
      "reference" : {
        "reference" : "Consent/SDOHCC-ConsentInformationDisclosure-example-1"
      },
      "name" : "consent-disclosure-example",
      "description" : "Example of patient HIPAA consent form for mental health providers (custodian). The consent (PDF form) content is encoded (base64)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-depression-condition-example-1.html"
      }],
      "reference" : {
        "reference" : "Condition/depression-condition-example-1"
      },
      "name" : "depression-example",
      "description" : "Example of patient depression",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-diabetes-condition-example-1.html"
      }],
      "reference" : {
        "reference" : "Condition/diabetes-condition-example-1"
      },
      "name" : "diabetes-example",
      "description" : "Example of patient diabetes",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-discharge-encounter-example-3.html"
      }],
      "reference" : {
        "reference" : "Encounter/discharge-encounter-example-3"
      },
      "name" : "discharge-encounter-example",
      "description" : "Example of patient discharge encounter",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-ed-encounter-example-1.html"
      }],
      "reference" : {
        "reference" : "Encounter/ed-encounter-example-1"
      },
      "name" : "ed-encounter-example",
      "description" : "Example of patient emergency room encounter",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Location"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-ed-location-example-1.html"
      }],
      "reference" : {
        "reference" : "Location/ed-location-example-1"
      },
      "name" : "ed-location-example",
      "description" : "Example of emergency dept. location",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-ekg-observation-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/ekg-observation-example-1"
      },
      "name" : "ekg-obs-example",
      "description" : "Example of patient ekg test result",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DiagnosticReport"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-ekg-impression-report-example-1.html"
      }],
      "reference" : {
        "reference" : "DiagnosticReport/ekg-impression-report-example-1"
      },
      "name" : "ekg-report-example",
      "description" : "Example of patient ekg impression",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AdverseEvent"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-fall-adverse-event-example-1.html"
      }],
      "reference" : {
        "reference" : "AdverseEvent/fall-adverse-event-example-1"
      },
      "name" : "fall-adverse-event-example-1",
      "description" : "Example of a patient fall recorded as an adverse event",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-fl-medicaid-example-1.html"
      }],
      "reference" : {
        "reference" : "Organization/fl-medicaid-example-1"
      },
      "name" : "fl-medicaid-example",
      "description" : "Example of Florida Medicaid (organization) - MyACCESS",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Immunization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-flu-vaccine-example-1.html"
      }],
      "reference" : {
        "reference" : "Immunization/flu-vaccine-example-1"
      },
      "name" : "flu-vaccine-example",
      "description" : "Example of patient flu vaccine (immunization)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Goal"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-food-insecurity-example-1.html"
      }],
      "reference" : {
        "reference" : "Goal/food-insecurity-example-1"
      },
      "name" : "food-insecurity-example",
      "description" : "Example of food insecurity (goal)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:extension"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-structuredefinition-program-info.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/program-info"
      },
      "name" : "Grant Program ID and Number",
      "description" : "This complex extension defines the representation of Grant Program ID as well as grant number.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-grief-condition-example-1.html"
      }],
      "reference" : {
        "reference" : "Condition/grief-condition-example-1"
      },
      "name" : "grief-example",
      "description" : "Example of patient history of grief",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Procedure"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-harm-reduction-example-1.html"
      }],
      "reference" : {
        "reference" : "Procedure/harm-reduction-example-1"
      },
      "name" : "harm-reduction-activities-example",
      "description" : "Example of patient harm reduction program",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-heart-rate-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/heart-rate-example-1"
      },
      "name" : "heart-rate-example",
      "description" : "Example of patient heart rate",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-height-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/height-example-1"
      },
      "name" : "height-example",
      "description" : "Example of patient body height",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-hemoglobin-a1c-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/hemoglobin-a1c-example-1"
      },
      "name" : "hemoglobin-a1c-example",
      "description" : "Example of Hemoglobin A1c test result",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Goal"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-housing-insecurity-example-1.html"
      }],
      "reference" : {
        "reference" : "Goal/housing-insecurity-example-1"
      },
      "name" : "housing-insecurity-example",
      "description" : "Example of housing insecurity (goal)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-hark-example-1.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/hark-example-1"
      },
      "name" : "Humiliation, Afraid, Rape, and Kick questionnaire (HARK)",
      "description" : "Example of interpersonal violence assessment/screening",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Coverage"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-medicaid-coverage-example-1.html"
      }],
      "reference" : {
        "reference" : "Coverage/medicaid-coverage-example-1"
      },
      "name" : "medicaid-coverage-example",
      "description" : "Example of patient Medicaid coverage",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ValueSet"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-valueset-mental-health-clinical-note-types.html"
      }],
      "reference" : {
        "reference" : "ValueSet/mental-health-clinical-note-types"
      },
      "name" : "Mental Health Clinical Note Types",
      "description" : "This ValueSet defines the LOINC codes for Mental Health Clinical Note types.",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "StructureDefinition:resource"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes.html"
      }],
      "reference" : {
        "reference" : "StructureDefinition/mental-health-clinical-notes"
      },
      "name" : "Mental Health Clinical Notes",
      "description" : "This profile on US Core DocumentReference constrains type to be of five allowable mental health clinical note types via binding to Mental Health Clinical Notes (ValueSet)",
      "exampleBoolean" : false
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-mental-health-consult-note-example-1.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/mental-health-consult-note-example-1"
      },
      "name" : "mental-health-consult-example",
      "description" : "Example of a mental health consult note. Clinical details of note content are encoded (base64)",
      "exampleCanonical" : "http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes|0.2.0"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-mental-health-discharge-summary-example-1.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/mental-health-discharge-summary-example-1"
      },
      "name" : "mental-health-discharge-example",
      "description" : "Example of a mental health dsicharge summary note. Clinical details of note content are encoded (base64)",
      "exampleCanonical" : "http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes|0.2.0"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-mental-health-hx-physical-example-1.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/mental-health-hx-physical-example-1"
      },
      "name" : "mental-health-physical-note-example",
      "description" : "Example of a mental health history and physical note. Clinical details of note content are encoded (base64)",
      "exampleCanonical" : "http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes|0.2.0"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-mental-health-procedure-example-1.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/mental-health-procedure-example-1"
      },
      "name" : "mental-health-procedure-note-example",
      "description" : "Example of a mental health procedure note. Clinical details of note content are encoded (base64)",
      "exampleCanonical" : "http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes|0.2.0"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "DocumentReference"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-mental-health-progress-example-1.html"
      }],
      "reference" : {
        "reference" : "DocumentReference/mental-health-progress-example-1"
      },
      "name" : "mental-health-progress-note-example",
      "description" : "Example of a mental health progress note. Clinical details of note content are encoded (base64)",
      "exampleCanonical" : "http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes|0.2.0"
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-mental-health-provider-example-1.html"
      }],
      "reference" : {
        "reference" : "Practitioner/mental-health-provider-example-1"
      },
      "name" : "mental-health-provider-example",
      "description" : "Example of mental health provider",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-metformin-discharge-med-example-1.html"
      }],
      "reference" : {
        "reference" : "MedicationRequest/metformin-discharge-med-example-1"
      },
      "name" : "metformin-discharge-example",
      "description" : "Example of discharge medication order of metformin",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Organization"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-mh-provider-example-1.html"
      }],
      "reference" : {
        "reference" : "Organization/mh-provider-example-1"
      },
      "name" : "mh-provider-example",
      "description" : "Example of patient mental health provider",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-cognitive-status-observation-example-3.html"
      }],
      "reference" : {
        "reference" : "Observation/cognitive-status-observation-example-3"
      },
      "name" : "Mini-Mental State Examination [MMSE]",
      "description" : "Example of a mental/cognitive health status assessment/screening",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-no-morphine-preference-observation-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/no-morphine-preference-observation-example-1"
      },
      "name" : "no-morphine-preference-obs-example",
      "description" : "Example of patient treatment preference for no morphine",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-non-smoker-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/non-smoker-example-1"
      },
      "name" : "non-smoker-example",
      "description" : "Example of patient smoking status",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-obs-encounter-example-2.html"
      }],
      "reference" : {
        "reference" : "Encounter/obs-encounter-example-2"
      },
      "name" : "obs-encounter-example",
      "description" : "Example of patient observation encounter",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Location"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-obs-location-example-1.html"
      }],
      "reference" : {
        "reference" : "Location/obs-location-example-1"
      },
      "name" : "obs-location-example",
      "description" : "Example of patient observation",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-oxygen-saturation-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/oxygen-saturation-example-1"
      },
      "name" : "oxygen-saturation-example",
      "description" : "Example of patient oxygen saturation",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-panic-attack-condition-example-1.html"
      }],
      "reference" : {
        "reference" : "Condition/panic-attack-condition-example-1"
      },
      "name" : "panic-attack-example",
      "description" : "Example of patients panic attack condition",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "MedicationRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-paroxetine-discharge-med-example-1.html"
      }],
      "reference" : {
        "reference" : "MedicationRequest/paroxetine-discharge-med-example-1"
      },
      "name" : "paroxetine-discharge-example",
      "description" : "Example of discharge medication order of paroxetine. This example includes a US Core 7.0.0 MedicationAdherence extension",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-phq-9-example-1.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/phq-9-example-1"
      },
      "name" : "Patient Health Questionnaire-9 (PHQ-9)",
      "description" : "Example of a depression assessment/screening",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Patient"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-bh-patient-example.html"
      }],
      "reference" : {
        "reference" : "Patient/bh-patient-example"
      },
      "name" : "patient-example",
      "description" : "Example of patient demographic information, which includes Veteran Status (missing from narrative)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Encounter"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-pcp-encounter-example-4.html"
      }],
      "reference" : {
        "reference" : "Encounter/pcp-encounter-example-4"
      },
      "name" : "pcp-encounter-example",
      "description" : "Example of patient ambulatory encounter with primary care provider",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-pcp-provider-example-1.html"
      }],
      "reference" : {
        "reference" : "Practitioner/pcp-provider-example-1"
      },
      "name" : "pcp-provider-example",
      "description" : "Example of Primary Care Provider",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-peanut-allergy-example-1.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/peanut-allergy-example-1"
      },
      "name" : "peanut-allergy-example",
      "description" : "Example of patient documented peanut allergy",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "AllergyIntolerance"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-penicillin-allergy-example-1.html"
      }],
      "reference" : {
        "reference" : "AllergyIntolerance/penicillin-allergy-example-1"
      },
      "name" : "penicillin-allergy-example",
      "description" : "Example of patient documented penicillin allergy",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Practitioner"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-ed-physician-example-1.html"
      }],
      "reference" : {
        "reference" : "Practitioner/ed-physician-example-1"
      },
      "name" : "physician-example",
      "description" : "Example of emergency room physician care team member",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "QuestionnaireResponse"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-BHP-QuestionnaireResponsePRAPAREExample-1.html"
      }],
      "reference" : {
        "reference" : "QuestionnaireResponse/BHP-QuestionnaireResponsePRAPAREExample-1"
      },
      "name" : "prapare-questionnaireresponse-example",
      "description" : "Example of SDOH assessment/screening",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-pregnancy-status-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/pregnancy-status-example-1"
      },
      "name" : "pregnancy-example",
      "description" : "Example of patient pregnancy status",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-provider-preference-observation-example-2.html"
      }],
      "reference" : {
        "reference" : "Observation/provider-preference-observation-example-2"
      },
      "name" : "provider-preference-obs-example",
      "description" : "Example of patient preference for healthcare professiona",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-respiratory-rate-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/respiratory-rate-example-1"
      },
      "name" : "respiratory-rate-example",
      "description" : "Example of patient respiratory rate",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "ServiceRequest"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-sdoh-referral-example-1.html"
      }],
      "reference" : {
        "reference" : "ServiceRequest/sdoh-referral-example-1"
      },
      "name" : "sdoh-referral-example",
      "description" : "Example of patient referral to a peer coaching program",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Goal"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-social-connection-example-1.html"
      }],
      "reference" : {
        "reference" : "Goal/social-connection-example-1"
      },
      "name" : "social-connection-example",
      "description" : "Example of an improving patient goal improve toward adequate social participation",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Condition"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-substance-abuse-condition-example-1.html"
      }],
      "reference" : {
        "reference" : "Condition/substance-abuse-condition-example-1"
      },
      "name" : "substance-abuse-example",
      "description" : "Example of patient history of substance use",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-temperature-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/temperature-example-1"
      },
      "name" : "temperature-example",
      "description" : "Example of patient body temperature",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Goal"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-transportation-insecurity-example-1.html"
      }],
      "reference" : {
        "reference" : "Goal/transportation-insecurity-example-1"
      },
      "name" : "transportation-insecurity-example",
      "description" : "Example of transportation insecurity (goal)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-usual-work-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/usual-work-example-1"
      },
      "name" : "usual-work-example-1",
      "description" : "Example of a patient's usual work (occupation history)",
      "exampleBoolean" : true
    },
    {
      "extension" : [{
        "url" : "http://hl7.org/fhir/tools/StructureDefinition/resource-information",
        "valueString" : "Observation"
      },
      {
        "url" : "http://hl7.org/fhir/StructureDefinition/implementationguide-page",
        "valueUri" : "ig-technical_artifacts-artifacts-example-weight-example-1.html"
      }],
      "reference" : {
        "reference" : "Observation/weight-example-1"
      },
      "name" : "weight-example",
      "description" : "Example of patient's weight",
      "exampleBoolean" : true
    }],
    "page" : {
      "nameUrl" : "toc.html",
      "title" : "Table of Contents",
      "generation" : "html",
      "page" : [{
        "nameUrl" : "index.html",
        "title" : "Home",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig.html",
        "title" : "Ig",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-background.html",
        "title" : "Ig Background",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-background-uscdi_bh_elements.html",
        "title" : "Ig Background Uscdi Bh Elements",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-change_log.html",
        "title" : "Ig Change Log",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-downloads.html",
        "title" : "Ig Downloads",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-home.html",
        "title" : "Ig Home",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-license.html",
        "title" : "Ig License",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-scope_and_usage.html",
        "title" : "Ig Scope and Usage",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts.html",
        "title" : "Ig Technical Artifacts",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts.html",
        "title" : "Ig Technical Artifacts Artifacts",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-codesystem-bh-funding-type-codes.html",
        "title" : "Ig Technical Artifacts Artifacts Codesystem Bh Funding Type Codes",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-codesystem-index.html",
        "title" : "Ig Technical Artifacts Artifacts Codesystem Index",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-ace-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Ace Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-adult-child-relatedperson-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Adult Child Relatedperson Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-alcohol-prevetion-education-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Alcohol Prevetion Education Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-alcohol-use-identification-test-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Alcohol Use Identification Test 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-anxiety-assessment-observation-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Anxiety Assessment Observation Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-ativan-discharge-med-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Ativan Discharge Med Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-average-blood-pressure-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Average Blood Pressure Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-barthel-index-functional-status-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Barthel Index Functional Status Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-benzo-medication-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Benzo Medication Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-benzo-order-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Benzo Order Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-bh-care-team-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Bh Care Team Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-bh-grant-info-observation-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Bh Grant Info Observation Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-bh-patient-example.html",
        "title" : "Ig Technical Artifacts Artifacts Example Bh Patient Example",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-bh-prevention-education-program-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Bh Prevention Education Program Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-BHP-QuestionnaireResponsePRAPAREExample-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example BHP Questionnaire Response PRAPARE Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-blood-pressure-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Blood Pressure Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-bupropion-discharge-med-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Bupropion Discharge Med Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-bupropion-dispense-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Bupropion Dispense Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-C-SSRS-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example C SSRS Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-chest-pain-condition-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Chest Pain Condition Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-cognitive-status-observation-example-3.html",
        "title" : "Ig Technical Artifacts Artifacts Example Cognitive Status Observation Example 3",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-depression-condition-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Depression Condition Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-diabetes-condition-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Diabetes Condition Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-disability-status-observation-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Disability Status Observation Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-discharge-encounter-example-3.html",
        "title" : "Ig Technical Artifacts Artifacts Example Discharge Encounter Example 3",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-ed-encounter-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Ed Encounter Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-ed-location-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Ed Location Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-ed-physician-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Ed Physician Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-ekg-impression-report-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Ekg Impression Report Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-ekg-observation-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Ekg Observation Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-fall-adverse-event-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Fall Adverse Event Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-fl-medicaid-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Fl Medicaid Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-flu-vaccine-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Flu Vaccine Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-food-insecurity-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Food Insecurity Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-grief-condition-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Grief Condition Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-hark-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Hark Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-harm-reduction-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Harm Reduction Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-heart-rate-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Heart Rate Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-height-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Height Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-hemoglobin-a1c-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Hemoglobin a 1 C Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-housing-insecurity-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Housing Insecurity Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-medicaid-coverage-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Medicaid Coverage Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-mental-health-consult-note-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Mental Health Consult Note Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-mental-health-discharge-summary-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Mental Health Discharge Summary Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-mental-health-hx-physical-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Mental Health Hx Physical Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-mental-health-procedure-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Mental Health Procedure Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-mental-health-progress-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Mental Health Progress Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-mental-health-provider-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Mental Health Provider Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-metformin-discharge-med-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Metformin Discharge Med Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-mh-provider-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Mh Provider Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-no-morphine-preference-observation-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example No Morphine Preference Observation Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-non-smoker-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Non Smoker Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-obs-encounter-example-2.html",
        "title" : "Ig Technical Artifacts Artifacts Example Obs Encounter Example 2",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-obs-location-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Obs Location Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-oxygen-saturation-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Oxygen Saturation Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-panic-attack-condition-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Panic Attack Condition Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-paroxetine-discharge-med-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Paroxetine Discharge Med Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-pcp-encounter-example-4.html",
        "title" : "Ig Technical Artifacts Artifacts Example Pcp Encounter Example 4",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-pcp-provider-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Pcp Provider Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-peanut-allergy-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Peanut Allergy Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-penicillin-allergy-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Penicillin Allergy Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-phq-9-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Phq 9 Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-pregnancy-status-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Pregnancy Status Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-provider-preference-observation-example-2.html",
        "title" : "Ig Technical Artifacts Artifacts Example Provider Preference Observation Example 2",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-respiratory-rate-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Respiratory Rate Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-sdoh-referral-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Sdoh Referral Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-SDOHCC-ConsentInformationDisclosure-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example SDOHCC Consent Information Disclosure Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-social-connection-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Social Connection Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-substance-abuse-condition-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Substance Abuse Condition Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-temperature-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Temperature Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-transportation-insecurity-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Transportation Insecurity Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-usual-work-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Usual Work Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-example-weight-example-1.html",
        "title" : "Ig Technical Artifacts Artifacts Example Weight Example 1",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-examples-index.html",
        "title" : "Ig Technical Artifacts Artifacts Examples Index",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-structuredefinition-bh-grant-info.html",
        "title" : "Ig Technical Artifacts Artifacts Structuredefinition Bh Grant Info",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-structuredefinition-index.html",
        "title" : "Ig Technical Artifacts Artifacts Structuredefinition Index",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-structuredefinition-mental-health-clinical-notes-page.html",
        "title" : "Ig Technical Artifacts Artifacts Structuredefinition Mental Health Clinical Notes Page",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-structuredefinition-program-info.html",
        "title" : "Ig Technical Artifacts Artifacts Structuredefinition Program Info",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-valueset-bh-funding-types.html",
        "title" : "Ig Technical Artifacts Artifacts Valueset Bh Funding Types",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-valueset-index.html",
        "title" : "Ig Technical Artifacts Artifacts Valueset Index",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-artifacts-valueset-mental-health-clinical-note-types.html",
        "title" : "Ig Technical Artifacts Artifacts Valueset Mental Health Clinical Note Types",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-bh_to_fhir_examples.html",
        "title" : "Ig Technical Artifacts Bh to Fhir Examples",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-technical_artifacts-bh_to_fhir_profiles.html",
        "title" : "Ig Technical Artifacts Bh to Fhir Profiles",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-user_story.html",
        "title" : "Ig User Story",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-user_story-full_story.html",
        "title" : "Ig User Story Full Story",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-user_story-quick_facts.html",
        "title" : "Ig User Story Quick Facts",
        "generation" : "html"
      },
      {
        "nameUrl" : "ig-user_story-summary_story.html",
        "title" : "Ig User Story Summary Story",
        "generation" : "html"
      }]
    },
    "parameter" : [{
      "code" : "path-resource",
      "value" : "input/capabilities"
    },
    {
      "code" : "path-resource",
      "value" : "input/examples"
    },
    {
      "code" : "path-resource",
      "value" : "input/extensions"
    },
    {
      "code" : "path-resource",
      "value" : "input/models"
    },
    {
      "code" : "path-resource",
      "value" : "input/operations"
    },
    {
      "code" : "path-resource",
      "value" : "input/profiles"
    },
    {
      "code" : "path-resource",
      "value" : "input/resources"
    },
    {
      "code" : "path-resource",
      "value" : "input/vocabulary"
    },
    {
      "code" : "path-resource",
      "value" : "input/maps"
    },
    {
      "code" : "path-resource",
      "value" : "input/testing"
    },
    {
      "code" : "path-resource",
      "value" : "input/history"
    },
    {
      "code" : "path-resource",
      "value" : "fsh-generated/resources"
    },
    {
      "code" : "path-pages",
      "value" : "template/config"
    },
    {
      "code" : "path-pages",
      "value" : "input/assets"
    },
    {
      "code" : "path-pages",
      "value" : "input/images"
    },
    {
      "code" : "path-tx-cache",
      "value" : "input-cache/txcache"
    }]
  }
}

```
